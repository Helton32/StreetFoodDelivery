<?php

namespace App\Http\Controllers;

use App\Models\AppointmentService;
use App\Models\RendezVousService;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RendezVousController extends Controller
{
    /**
     * Affiche le formulaire de sélection de service.
     */
    public function index()
    {
        $categories = \App\Models\ServiceCategory::with(['subcategories' => function($query) {
            $query->active()->ordered()->with(['services' => function($q) {
                $q->active()->ordered();
            }]);
        }, 'services' => function($query) {
            $query->whereNull('subcategory_id')->active()->ordered();
        }])
        ->active()
        ->ordered()
        ->get();

        return view('rendez-vous.index', compact('categories'));
    }

    /**
     * Affiche le formulaire de sélection de date et d'heure.
     */
    public function selectDateTime(Request $request, $serviceId)
    {
        $service = AppointmentService::findOrFail($serviceId);
        
        // Récupérer les dates disponibles (pour les 30 prochains jours)
        $dates = [];
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(30);
        
        // Créer une copie de startDate pour éviter de modifier l'original dans la boucle
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            // Ne pas inclure le dimanche (jour 0)
            if ($currentDate->dayOfWeek !== 0) {
                $dates[] = [
                    'date' => $currentDate->format('Y-m-d'),
                    'formatted' => $currentDate->locale('fr')->isoFormat('dddd D MMMM YYYY'),
                    'day_of_week' => $currentDate->dayOfWeek
                ];
            }
            // Passer au jour suivant
            $currentDate = $currentDate->copy()->addDay();
        }
        
        return view('rendez-vous.select-date-time', compact('service', 'dates'));
    }

    /**
     * Récupère les créneaux horaires disponibles pour une date et un service donnés.
     */
    public function getAvailableTimeSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_id' => 'required|exists:appointment_services,id'
        ]);
        
        $date = Carbon::parse($request->date);
        $service = AppointmentService::findOrFail($request->service_id);
        
        // Extraire la durée du service (format: "30min" -> 30)
        $duration = 30; // Durée par défaut en minutes
        if ($service->duration) {
            preg_match('/(\d+)/', $service->duration, $matches);
            if (isset($matches[1])) {
                $duration = (int)$matches[1];
            }
        }
        
        // Pour les besoins de la démonstration, générons des créneaux horaires fictifs
        // car les TimeSlots pourraient ne pas être correctement configurés dans la base de données
        $availableSlots = [];
        
        // Générer des créneaux de 9h à 12h et de 14h à 18h
        $morningStart = 9;
        $morningEnd = 12;
        $afternoonStart = 14;
        $afternoonEnd = 18;
        
        // Créneaux du matin
        for ($hour = $morningStart; $hour < $morningEnd; $hour++) {
            $startTime = sprintf('%02d:00', $hour);
            $endTime = sprintf('%02d:30', $hour);
            $availableSlots[] = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'formatted' => $startTime . ' - ' . $endTime
            ];
            
            $startTime = sprintf('%02d:30', $hour);
            $endTime = sprintf('%02d:00', $hour + 1);
            $availableSlots[] = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'formatted' => $startTime . ' - ' . $endTime
            ];
        }
        
        // Créneaux de l'après-midi
        for ($hour = $afternoonStart; $hour < $afternoonEnd; $hour++) {
            $startTime = sprintf('%02d:00', $hour);
            $endTime = sprintf('%02d:30', $hour);
            $availableSlots[] = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'formatted' => $startTime . ' - ' . $endTime
            ];
            
            $startTime = sprintf('%02d:30', $hour);
            $endTime = sprintf('%02d:00', $hour + 1);
            $availableSlots[] = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'formatted' => $startTime . ' - ' . $endTime
            ];
        }
        
        return response()->json($availableSlots);
    }

    /**
     * Affiche le formulaire de confirmation et de saisie des informations client.
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:appointment_services,id',
            'date' => 'required|date',
            'start_time' => 'required',
        ]);
        
        $service = AppointmentService::findOrFail($request->service_id);
        $date = Carbon::parse($request->date);
        $startTime = $request->start_time;
        
        // Calculer l'heure de fin en fonction de la durée du service
        $duration = 30; // Durée par défaut en minutes
        if ($service->duration) {
            preg_match('/(\d+)/', $service->duration, $matches);
            if (isset($matches[1])) {
                $duration = (int)$matches[1];
            }
        }
        
        $endTime = Carbon::parse($startTime)->addMinutes($duration)->format('H:i');
        
        return view('rendez-vous.confirm', compact('service', 'date', 'startTime', 'endTime'));
    }

    /**
     * Enregistre le rendez-vous.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:appointment_services,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email|max:255',
            'client_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);
        
        try {
            // Créer le rendez-vous
            $rendezVous = new RendezVousService();
            if (Auth::check()) {
                $rendezVous->user_id = Auth::id();
            }
            $rendezVous->service_id = $request->service_id;
            $rendezVous->date = $request->date;
            $rendezVous->start_time = $request->start_time;
            $rendezVous->end_time = $request->end_time;
            $rendezVous->client_name = $request->client_name;
            $rendezVous->client_email = $request->client_email;
            $rendezVous->client_phone = $request->client_phone;
            $rendezVous->notes = $request->notes;
            $rendezVous->status = 'confirmed';
            $rendezVous->save();
            
            return redirect()->route('rendez-vous.success')->with('rendezVous', $rendezVous->id);
        } catch (\Exception $e) {
            // Log l'erreur mais afficher un message plus convivial à l'utilisateur
            \Log::error("Erreur lors de l'enregistrement du rendez-vous : " . $e->getMessage());
            return back()->withInput()->with('error', "Une erreur est survenue lors de l'enregistrement de votre rendez-vous. Veuillez réessayer ou contacter l'institut directement.");
        }
    }

    /**
     * Affiche la page de confirmation de réservation.
     */
    public function success()
    {
        $rendezVousId = session('rendezVous');
        
        if (!$rendezVousId) {
            return redirect()->route('rdv')->with('error', 'Rendez-vous non trouvé. Veuillez essayer à nouveau.');
        }
        
        try {
            $rendezVous = RendezVousService::with('service')->findOrFail($rendezVousId);
            return view('rendez-vous.success', compact('rendezVous'));
        } catch (\Exception $e) {
            \Log::error("Erreur lors de la récupération du rendez-vous : " . $e->getMessage());
            return redirect()->route('rdv')->with('error', "Impossible de récupérer les détails de votre rendez-vous. Veuillez contacter l'institut pour confirmer votre réservation.");
        }
    }
}
