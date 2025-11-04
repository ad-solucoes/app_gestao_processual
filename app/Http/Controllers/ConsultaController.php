<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;

class ConsultaController extends Controller
{
    public function usuarios($tipo)
    {
        return view('consultas.usuarios', [
            'tipo' => $tipo
        ]);
    }

    public function licitacoes($tipo)
    {
        return view('consultas.licitacoes', [
            'tipo' => $tipo
        ]);
    }

    public function solicitacoes($tipo)
    {
        return view('consultas.solicitacoes', [
            'tipo' => $tipo
        ]);
    }

    public function processos($tipo)
    {
        return view('consultas.processos', [
            'tipo' => $tipo
        ]);
    }

    public function impressao(Request $request, $consulta)
    {   
        // Usuários
        if($consulta == 'usuarios'){       
            // Usuários > Logs de Atividade 
            if($request->tipo == 'logs'){
                $pdf = PDF::loadView('consultas.impressos.usuarios.logs', [
                    'data' => ''
                ]);

                $pdf->setPaper('A4', 'portrait');//landscape ou portrait
                return $pdf->stream('usuarios-logs.pdf');
            }
            // Usuários > Acessos
            elseif($request->tipo == 'acessos'){
                $pdf = PDF::loadView('consultas.impressos.usuarios.acessos', [
                    'data' => ''
                ]);

                $pdf->setPaper('A4', 'portrait');//landscape ou portrait
                return $pdf->stream('usuarios-acessos.pdf');
            }
        }elseif($consulta == 'licitacoes'){        
            $pdf = PDF::loadView('consultas.impressos.licitacoes', [
                'data' => ''
            ]);

            $pdf->setPaper('A4', 'portrait');//landscape ou portrait
            return $pdf->stream('licitacoes.pdf');
        }elseif($consulta == 'solicitacoes'){        
            $pdf = PDF::loadView('consultas.impressos.solicitacoes', [
                'data' => ''
            ]);

            $pdf->setPaper('A4', 'portrait');//landscape ou portrait
            return $pdf->stream('solicitacoes.pdf');
        }elseif($consulta == 'processos'){        
            $pdf = PDF::loadView('consultas.impressos.processos', [
                'data' => ''
            ]);

            $pdf->setPaper('A4', 'portrait');//landscape ou portrait
            return $pdf->stream('processos.pdf');
        }
    }
}
