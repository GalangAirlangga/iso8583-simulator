<?php

namespace App\Http\Controllers;

use App\Models\SimulatorLog;
use App\Models\SimulatorProfile;
use Illuminate\Http\Request;
use TerminalHero\Iso8583\Iso8583;

class SimulatorController extends Controller
{
    public function index()
    {
        $profiles = SimulatorProfile::withCount('fields')->orderBy('id')->get();
        $logs = SimulatorLog::latest()->limit(20)->get();

        return view('simulator.index', compact('profiles', 'logs'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'mode' => 'required|in:echo,custom',
        ]);

        $profile = SimulatorProfile::create([
            'name'         => $request->name,
            'mode'         => $request->mode,
            'response_code' => $request->response_code ?? '00',
            'response_mti' => $request->response_mti ?? '0210',
            'active'       => true,
        ]);

        return redirect()->route('simulator.edit', $profile->id)
            ->with('success', 'Profile created. Now configure the bits.');
    }

    public function edit($id)
    {
        $profile = SimulatorProfile::with('fields')->findOrFail($id);
        $fieldNames = $this->fieldNameMap();
        $enabledBits = $profile->fields()->where('enabled', true)->pluck('value', 'bit');

        return view('simulator.edit', compact('profile', 'fieldNames', 'enabledBits'));
    }

    public function updateBits(Request $request, $id)
    {
        $profile = SimulatorProfile::findOrFail($id);

        $profile->update($request->only(['response_code', 'response_mti']));

        // Replace all fields
        $profile->fields()->delete();

        $bits = $request->input('bits', []);
        foreach ($bits as $bit => $data) {
            $enabled = ($data['enabled'] ?? false) === 'on' || ($data['enabled'] ?? false) === true || ($data['enabled'] ?? false) === '1';
            $value = $data['value'] ?? '';
            if ($enabled) {
                $profile->fields()->create([
                    'bit'     => (int) $bit,
                    'value'   => $value,
                    'enabled' => true,
                ]);
            }
        }

        if ($request->has('mode')) {
            $profile->update(['mode' => $request->mode]);
        }

        return back()->with('success', 'Profile bits updated.');
    }

    public function toggleActive($id)
    {
        $profile = SimulatorProfile::findOrFail($id);
        $profile->update(['active' => ! $profile->active]);
        return back()->with('success', "Profile '{$profile->name}' " . ($profile->active ? 'activated' : 'deactivated'));
    }

    public function destroy($id)
    {
        SimulatorProfile::findOrFail($id)->delete();
        return redirect()->route('simulator.index')->with('success', 'Profile deleted.');
    }

    public function logs()
    {
        $logs = SimulatorLog::latest()->limit(100)->get();
        return view('simulator.logs', compact('logs'));
    }

    public function test(Request $request)
    {
        $request->validate(['raw' => 'required|string']);

        $iso = new Iso8583();
        try {
            $parsed = $iso->parse($request->raw);
            return response()->json(['ok' => true, 'parsed' => $parsed->toArray()]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    protected function fieldNameMap(): array
    {
        return [
            2 => 'PAN', 3 => 'Processing Code', 4 => 'Amount', 7 => 'Transmission D/T',
            11 => 'STAN', 12 => 'Local Time', 13 => 'Local Date', 14 => 'Expiry',
            18 => 'Merchant Type', 22 => 'POS Entry Mode', 25 => 'POS Condition Code',
            32 => 'Acquiring Inst ID', 35 => 'Track 2', 37 => 'RRN', 38 => 'Auth ID Resp',
            39 => 'Response Code', 41 => 'Terminal ID', 42 => 'Merchant ID', 43 => 'Card Acceptor',
            48 => 'Additional Data', 49 => 'Currency', 52 => 'PIN', 55 => 'EMV Data',
            57 => 'Additional Nat', 62 => 'Private Data', 63 => 'Private Data 2', 90 => 'Original Data',
            96 => 'Security MAC', 100 => 'Receiving Inst', 102 => 'Account 1', 103 => 'Account 2',
            123 => 'Private 123', 128 => 'MAC 2',
        ];
    }
}