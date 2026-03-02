<?php

use Livewire\Component;
use Livewire\Attributes\On;

new class extends Component
{
    // VARIABLES
    public $cantidad = 0;
    public $resultado = 0;
    public $tipo = 'cm_mts'; // MODO DEFAULT

    // En Livewire 3, este método detecta cambios automáticamente
    public function updated($propertyName)
    {
        $this->convertir();
    }

    public function convertir()
    {
        // Si no es un número, el resultado es 0
        if (!is_numeric($this->cantidad)) {
            $this->resultado = 0;
            return;
        }

        // La lógica de las conversiones
        $this->resultado = match ($this->tipo) {
            'cm_mts' => $this->cantidad / 100,
            'lt_gal' => $this->cantidad * 0.264172,
            'yd_mts' => $this->cantidad * 0.9144,
            'in_cm'  => $this->cantidad * 2.54,
            'oz_ml'  => $this->cantidad * 29.5735,
            default  => 0,
        };
    }
};
?>

<div style="background-color: #0d0d0d; color: #fff; padding: 30px; border-radius: 15px; border: 2px solid #ff00ff; box-shadow: 0 0 20px #ff00ff; font-family: 'Courier New', Courier, monospace;">
    <h1 style="text-align: center; color: #00f2ff; text-shadow: 0 0 10px #00f2ff; text-transform: uppercase;">
        Convertidor chido
    </h1>
    <h3 style="text-align: center; color: #00f2ff; text-shadow: 0 0 10px #00f2ff; text-transform: uppercase;">
        By Cocobongos dev B)
    </h3>

    <div style="display: flex; justify-content: space-around; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        @php
            $opciones = [
                'cm_mts' => 'Cm a Mts',
                'lt_gal' => 'Lt a Gal',
                'yd_mts' => 'Yd a Mts',
                'in_cm'  => 'In a Cm',
                'oz_ml'  => 'Oz a Ml'
            ];
        @endphp

        @foreach($opciones as $key => $label)
            <button
                wire:click="$set('tipo', '{{ $key }}')"
                style="padding: 10px 15px; cursor: pointer; border: 1px solid #00f2ff; background: {{ $tipo == $key ? '#00f2ff' : 'transparent' }}; color: {{ $tipo == $key ? '#000' : '#00f2ff' }}; font-weight: bold; transition: 0.3s; text-transform: uppercase;"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div style="text-align: center; background: #1a1a1a; padding: 20px; border-radius: 10px;">
        <p style="margin-bottom: 10px; color: #ff00ff;">MODO SELECCIONADO: <span style="text-decoration: underline;">{{ strtoupper($tipo) }}</span></p>

        <input
            type="number"
            wire:model.live="cantidad"
            placeholder="Ingresa valor..."
            style="width: 80%; padding: 15px; font-size: 1.2rem; background: #000; color: #00f2ff; border: 1px solid #00f2ff; text-align: center; outline: none;"
        >

        <div style="margin-top: 30px;">
            <p style="font-size: 0.9rem; color: #888;">RESULTADO FINAL:</p>
            <h2 style="font-size: 3rem; margin: 0; color: #00f2ff; text-shadow: 0 0 15px #00f2ff;">
                {{ number_format($resultado, 4) }}
            </h2>
        </div>
    </div>
</div>
