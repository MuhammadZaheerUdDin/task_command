<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class MiniPingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mini:ping {--mode=ok}';

    /**
     * The console command description.
     *
     * @var string
     */

    protected $description = 'Command description for fake partner response with code and payload';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mode = $this->option('mode');

        $payload = [
            "lead" => [
                "email" => "john@example.com",
                "phone" => "5551112233"
            ],
            "send" => [
                "campaign" => "TEST",
                "country" => "mx"
            ]
        ];
        $url = "http://127.0.0.1:8000/fake-partner?mode={$mode}";

        try {
            $response = Http::timeout(10)
                ->withoutVerifying()        // disables SSL verification
                ->asJson()                  // sends JSON payload
                ->withHeaders(['X-Trace' => 'mini'])
                ->post($url, $payload);
        } catch (\Exception $exception) {
            $this->error('Error: ' . $exception->getMessage());
            return 0;
        }
        $code = $response->status();
        $state = 'invalid';
        if ($code === 204) {
            $state = 'invalid';
        } else {
            $json = $response->json();
            $status = data_get($json, 'result.status');

            if ($status === 'accepted') {
                $state = 'valid';
                $token = data_get($json, 'result.token');
                $payload['send']['sessionId'] = $token;
            } elseif ($status === 'duplicate') {
                $state = 'duplicate';
            } else {
                $state = 'invalid';
            }
        }
        $this->line("State: {$state}");
        $this->line(json_encode($payload, JSON_PRETTY_PRINT));
        return 0;
    }

}
