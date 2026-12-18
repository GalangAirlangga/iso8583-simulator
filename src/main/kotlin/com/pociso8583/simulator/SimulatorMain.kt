package com.pociso8583.simulator

import com.pociso8583.library.iso8583.buildMessage
import com.pociso8583.library.iso8583.BuilderState
import com.pociso8583.library.iso8583.config.getDefaultFieldMap
import java.util.concurrent.TimeUnit

fun main() {
    println("Starting ISO 8583 Simulator")
    
    // Get field map from the library
    val fieldMap = getDefaultFieldMap()
    val fieldConfigs = fieldMap.values.toList()
    
    // Simple loop that sends messages every second
    while (true) {
        // Create a simple ISO 8583 message (financial request 0200)
        val builderState = BuilderState(
            mti = "0200",
            selectedBits = listOf(3, 4, 7, 11, 39, 41, 49),
            fieldValues = mapOf(
                3 to "000000",
                4 to "1000",
                7 to java.time.format.DateTimeFormatter.ofPattern("yyyyMMddHHmmss")
                    .format(java.time.LocalDateTime.now()),
                11 to "000001",
                39 to "00",
                41 to "TEST_MERCHANT",
                49 to "USD"
            ),
            outputFormat = "ascii"
        )
        
        val buildResult = buildMessage(builderState, fieldConfigs)
        
        if (buildResult.success) {
            println("Built message: ${buildResult.message}")
        } else {
            println("Build failed: ${buildResult.errors.joinToString(", ")}")
        }
        
        TimeUnit.MILLISECONDS.sleep(1000)
    }
}
