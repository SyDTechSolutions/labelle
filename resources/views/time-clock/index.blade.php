@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Control de Horas</h3>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#time-clock-report-tab" role="tab">Reporte</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#time-clock-admin-tab" role="tab">Dispositivos y empleados</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="time-clock-report-tab" role="tabpanel">
            <time-clock-report></time-clock-report>
        </div>
        <div class="tab-pane fade" id="time-clock-admin-tab" role="tabpanel">
            <time-clock-admin></time-clock-admin>
        </div>
    </div>
</div>
@endsection
