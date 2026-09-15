<?php

namespace App\Console\Commands;

use App\Models\SimulatorLog;
use App\Models\SimulatorProfile;
use App\Services\IsoSimulatorService;
use Illuminate\Console\Command;

class SimulatorServe extends Command
{
    protected $signature = 'simulator:serve
        {--port=9001 : TCP port to listen on}
        {--host=127.0.0.1 : Bind address}
        {--profile= : Profile ID (default: first active profile)}';

    protected $description = 'Run the ISO8583 TCP simulator server';

    public function handle(IsoSimulatorService $service): int
    {
        $port   = (int) $this->option('port');
        $host   = $this->option('host');
        $profileId = $this->option('profile');

        $profile = $profileId
            ? SimulatorProfile::findOrFail($profileId)
            : SimulatorProfile::where('active', true)->first();

        if (! $profile) {
            $this->error('No active simulator profile found. Create one first.');
            return self::FAILURE;
        }

        $this->info("ISO8583 simulator listening on tcp://{$host}:{$port}");
        $this->info("Profile: [{$profile->id}] {$profile->name} (mode: {$profile->mode}, RC: {$profile->response_code})");
        $this->info('Press Ctrl+C to stop.');

        $server = stream_socket_server("tcp://{$host}:{$port}", $errno, $errstr);
        if (! $server) {
            $this->error("Failed to bind: $errstr ($errno)");
            return self::FAILURE;
        }

        while (true) {
            $conn = @stream_socket_accept($server, 3600);
            if (! $conn) {
                continue;
            }

            stream_set_timeout($conn, 30);
            $raw = fread($conn, 65535);

            if ($raw === false || $raw === '') {
                fclose($conn);
                continue;
            }

            $this->process($service, $profile, $raw, $conn);
            fclose($conn);
        }

        return self::SUCCESS;
    }

    protected function process(IsoSimulatorService $service, SimulatorProfile $profile, string $raw, $conn): void
    {
        $log = new SimulatorLog();
        $log->profile_id   = $profile->id;
        $log->client_addr  = stream_socket_get_name($conn, true) ?? 'unknown';
        $log->request_raw  = $raw;
        $log->status       = 'ok';

        try {
            $result = $service->respond($profile, $raw);
            fwrite($conn, $result['response_raw']);

            $log->mti            = $result['message']->getMti();
            $log->response_raw   = $result['response_raw'];
            $log->response_parsed = $result['message']->toArray();
            $log->request_parsed = $service->tryParseToArray($raw);

            $this->info(sprintf(
                "[%s] %s -> %s (%s bytes)",
                now()->format('H:i:s'),
                $log->client_addr,
                $log->mti,
                strlen($result['response_raw'])
            ));
        } catch (\Throwable $e) {
            $log->status = 'error';
            $log->error  = $e->getMessage();
            $this->error('ERROR: ' . $e->getMessage());
        }

        $log->save();
    }
}