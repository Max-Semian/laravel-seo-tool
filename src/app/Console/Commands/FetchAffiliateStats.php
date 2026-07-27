<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AffiliateStat;
use Illuminate\Support\Facades\Http;

class FetchAffiliateStats extends Command
{
    protected $signature = 'affiliate:fetch';
    protected $description = 'Fetch affiliate stats from API and store in DB';

    public function handle()
    {
        $url = 'https://restless-leaf-97a3.ceo-b86.workers.dev/';
        $this->info("Fetching from: $url");

        try {
            $response = Http::timeout(60)->get($url);
            if (!$response->successful()) {
                $this->error('HTTP ' . $response->status());
                return 1;
            }
            $data = $response->json();
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }

        $tabs = $data['tabs'] ?? [];
        $sheets = $data['sheets'] ?? [];
        $months = array_diff($tabs, ['Sheet1', 'Sheet2']);
        $now = now();
        $count = 0;

        foreach ($months as $month) {
            $rows = $sheets[$month] ?? [];
            if (empty($rows)) continue;

            foreach ($rows as $row) {
                $affiliateId = null;
                $playerId = null;
                $country = null;
                $deposit = 0;
                $bet = 0;

                foreach ($row as $key => $val) {
                    if (is_numeric($key) && $affiliateId === null) {
                        $affiliateId = (string)$key;
                        $playerId = (string)$val;
                    } elseif ($key === 'Myanmar (Burma)' && $country === null) {
                        $country = (string)$val;
                    } elseif (is_numeric($key) && $deposit === 0) {
                        $deposit = (float)$val;
                    } elseif (is_numeric($key) && $bet === 0) {
                        $bet = (float)$val;
                    }
                }

                if (!$affiliateId) continue;

                AffiliateStat::create([
                    'affiliate_id' => $affiliateId,
                    'player_id' => $playerId,
                    'country' => $country,
                    'month' => $month,
                    'deposit_sum' => $deposit,
                    'bet_sum' => $bet,
                    'fetched_at' => $now,
                ]);
                $count++;
            }
        }

        $this->info("Imported $count records from " . count($months) . " months.");
        return 0;
    }
}