<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use  App\Models\Starship;
class ImportShips extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:ships';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $first = true;
        $page = 1;
        $results = [];
        while($first || (isset($resp) && !empty($resp->next))) {
            $first = false;
            $url = "https://swapi.dev/api/starships/?page={$page}";
    
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
            $resp = curl_exec($curl);
            curl_close($curl);
            $resp = json_decode($resp);
    
            $results = array_merge($results, $resp->results);
            $page++;
        }
        foreach ($results as $key => $result) {
            $ship = new Starship();
            $ship->name = $result->name;
            $ship->model = $result->model;
            $ship->manufacturer = $result->manufacturer;
            $ship->cost_in_credits = $result->cost_in_credits;
            $ship->length = $result->length;
            $ship->max_atmosphering_speed = $result->max_atmosphering_speed;
            $ship->crew = $result->crew;
            $ship->passengers = $result->passengers;
            $ship->cargo_capacity = $result->cargo_capacity;
            $ship->consumables = $result->consumables;
            $ship->hyperdrive_rating = $result->hyperdrive_rating;
            $ship->MGLT = $result->MGLT;
            $ship->starship_class = $result->starship_class;

            $ship->films = $result->films;
            $ship->pilots = $result->pilots;
            $ship->save();
        }
    }
}
