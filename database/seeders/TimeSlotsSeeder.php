<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Horaires du lundi au vendredi
        for ($day = 1; $day <= 5; $day++) {
            // Matin : 9h - 12h, par tranches de 30 minutes
            for ($hour = 9; $hour < 12; $hour++) {
                TimeSlot::create([
                    'day_of_week' => $day,
                    'start_time' => sprintf('%02d:00:00', $hour),
                    'end_time' => sprintf('%02d:30:00', $hour),
                    'is_available' => true,
                ]);
                
                TimeSlot::create([
                    'day_of_week' => $day,
                    'start_time' => sprintf('%02d:30:00', $hour),
                    'end_time' => sprintf('%02d:00:00', $hour + 1),
                    'is_available' => true,
                ]);
            }
            
            // Après-midi : 14h - 18h, par tranches de 30 minutes
            for ($hour = 14; $hour < 18; $hour++) {
                TimeSlot::create([
                    'day_of_week' => $day,
                    'start_time' => sprintf('%02d:00:00', $hour),
                    'end_time' => sprintf('%02d:30:00', $hour),
                    'is_available' => true,
                ]);
                
                TimeSlot::create([
                    'day_of_week' => $day,
                    'start_time' => sprintf('%02d:30:00', $hour),
                    'end_time' => sprintf('%02d:00:00', $hour + 1),
                    'is_available' => true,
                ]);
            }
        }
        
        // Samedi: 9h - 13h, par tranches de 30 minutes
        for ($hour = 9; $hour < 13; $hour++) {
            TimeSlot::create([
                'day_of_week' => 6,
                'start_time' => sprintf('%02d:00:00', $hour),
                'end_time' => sprintf('%02d:30:00', $hour),
                'is_available' => true,
            ]);
            
            TimeSlot::create([
                'day_of_week' => 6,
                'start_time' => sprintf('%02d:30:00', $hour),
                'end_time' => sprintf('%02d:00:00', $hour + 1),
                'is_available' => true,
            ]);
        }
        
        // Dimanche: fermé
        // On ne crée pas de créneaux pour le dimanche (jour 0)
    }
}
