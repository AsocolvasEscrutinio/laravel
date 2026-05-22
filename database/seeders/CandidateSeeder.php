<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        Candidate::truncate();

        $candidates = [
            [
                'nombre'        => 'Iván Cepeda Castro',
                'partido'       => 'Movimiento Político Pacto Histórico',
                'numero_lista'  => '1',
                'color_partido' => '#c0392b',
                'activo'        => true,
                'orden'         => 1,
            ],
            [
                'nombre'        => 'Paloma Valencia Laserna',
                'partido'       => 'Partido Centro Democrático',
                'numero_lista'  => '2',
                'color_partido' => '#2980b9',
                'activo'        => true,
                'orden'         => 2,
            ],
            [
                'nombre'        => 'Abelardo de la Espriella Otero',
                'partido'       => 'GSC "Defensores de la Patria"',
                'numero_lista'  => '3',
                'color_partido' => '#27ae60',
                'activo'        => true,
                'orden'         => 3,
            ],
            [
                'nombre'        => 'Claudia López Hernández',
                'partido'       => 'GSC "Con Claudia Imparables"',
                'numero_lista'  => '4',
                'color_partido' => '#8e44ad',
                'activo'        => true,
                'orden'         => 4,
            ],
            [
                'nombre'        => 'Sergio Fajardo Valderrama',
                'partido'       => 'Partido Dignidad & Compromiso',
                'numero_lista'  => '5',
                'color_partido' => '#e67e22',
                'activo'        => true,
                'orden'         => 5,
            ],
            [
                'nombre'        => 'Clara López Obregón',
                'partido'       => 'Partido Todos Somos Colombia',
                'numero_lista'  => '6',
                'color_partido' => '#16a085',
                'activo'        => true,
                'orden'         => 6,
            ],
            [
                'nombre'        => 'Luis Gilberto Murillo Urrutia',
                'partido'       => 'Sectores independientes',
                'numero_lista'  => '7',
                'color_partido' => '#7f8c8d',
                'activo'        => true,
                'orden'         => 7,
            ],
            [
                'nombre'        => 'Óscar Lizcano Arango',
                'partido'       => 'GSC "Romper el Sistema"',
                'numero_lista'  => '8',
                'color_partido' => '#2c3e50',
                'activo'        => true,
                'orden'         => 8,
            ],
            [
                'nombre'        => 'Miguel Uribe Londoño',
                'partido'       => 'GSC / Sectores independientes',
                'numero_lista'  => '9',
                'color_partido' => '#636e72',
                'activo'        => true,
                'orden'         => 9,
            ],
            [
                'nombre'        => 'Roy Barreras Montealegre',
                'partido'       => 'Partido Político La Fuerza',
                'numero_lista'  => '10',
                'color_partido' => '#d35400',
                'activo'        => true,
                'orden'         => 10,
            ],
            [
                'nombre'        => 'Carlos Caicedo Omar',
                'partido'       => 'Fuerza Ciudadana',
                'numero_lista'  => '11',
                'color_partido' => '#1abc9c',
                'activo'        => true,
                'orden'         => 11,
            ],
            [
                'nombre'        => 'Raúl Botero Jaramillo',
                'partido'       => 'Partido Demócrata Colombiano',
                'numero_lista'  => '12',
                'color_partido' => '#2e4057',
                'activo'        => true,
                'orden'         => 12,
            ],
            [
                'nombre'        => 'Sondra Macollins Garvin Pinto',
                'partido'       => 'GSC "Sondra Macollins, Abogada de Hierro"',
                'numero_lista'  => '13',
                'color_partido' => '#e91e63',
                'activo'        => true,
                'orden'         => 13,
            ],
            [
                'nombre'        => 'Gustavo Matamoros Camacho',
                'partido'       => 'Partido Ecologista Colombiano',
                'numero_lista'  => '14',
                'color_partido' => '#4caf50',
                'activo'        => true,
                'orden'         => 14,
            ],
        ];

        foreach ($candidates as $data) {
            Candidate::create($data);
        }
    }
}
