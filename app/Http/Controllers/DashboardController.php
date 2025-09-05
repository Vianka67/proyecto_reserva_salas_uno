<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login');
            }
            
            // Datos comunes
            $data = [
                'user' => $user,
                'salasDisponibles' => Sala::where('estado', 'disponible')->count(),
                'reservasHoy' => Reserva::whereDate('fecha_inicio', Carbon::today())
                    ->where('estado', 'activa')
                    ->count(),
            ];

            // Datos específicos por rol
            switch ($user->role) {
                case 'admin':
                    return $this->adminDashboard($data);
                case 'docente':
                    return $this->docenteDashboard($data);
                case 'estudiante':
                    return $this->estudianteDashboard($data);
                default:
                    return $this->defaultDashboard($data);
            }
        } catch (\Exception $e) {
            // Log del error - CORREGIDO
            Log::error('Error en DashboardController: ' . $e->getMessage());
            
            // Redirección con mensaje de error
            return redirect()->back()->with('error', 'Ocurrió un error al cargar el dashboard.');
        }
    }

    // ... resto de los métodos sin cambios ...
}