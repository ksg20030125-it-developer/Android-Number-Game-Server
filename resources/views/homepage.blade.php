@extends('layouts.master')

@section ('content')

<div id="project-dashboard" class="page-layout simple right-sidebar">

    <div class="page-content-wrapper custom-scrollbar">

        <!-- HEADER -->
        <div class="page-header bg-secondary text-auto d-flex flex-column justify-content-between px-6 pt-4 pb-0">

            <div class="row no-gutters align-items-start justify-content-between flex-nowrap">

                <div>
                    <span class="h2">Bem-vindo de volta, {{ explode(' ', Auth::user()->nome)[0] }}!</span>
                </div>

                <button type="button" class="sidebar-toggle-button btn btn-icon d-block d-xl-none" data-fuse-bar-toggle="dashboard-project-sidebar" aria-label="Toggle sidebar">
                    <i class="icon icon-menu"></i>
                </button>
            </div>

            <div class="row no-gutters align-items-center project-selection">

                <div class="selected-project h6 px-4 py-2">Loto+ Backend App</div>

                <div class="project-selector">
                    <button type="button" class="btn btn-icon">
                        <i class="icon icon-dots-horizontal"></i>
                    </button>
                </div>

            </div>

        </div>
        <!-- / HEADER -->

        <div class="page-content">

            <ul class="nav nav-tabs" id="myTab" role="tablist">

                <li class="nav-item">
                    <a class="nav-link btn active" id="home-tab" data-toggle="tab" href="#home-tab-pane" role="tab" aria-controls="home-tab-pane" aria-expanded="true">Home</a>
                </li>

            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active p-3" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab">

                    <!-- WIDGET GROUP -->
                    <div class="widget-group row no-gutters">

                        <!-- WIDGET 1 -->
                        <div class="col-12 col-sm-6 col-xl-3 p-3">

                            <div class="widget widget1 card">

                                <div class="widget-header pl-4 pr-2 row no-gutters align-items-center justify-content-between">

                                    <div class="col">
                                        <span class="h6">Pules</span>
                                    </div>

                                    <div class="col">

                                        <select class="h6 custom-select" id="cmbPule">
                                            <option selected="" value="today">Hoje</option>
                                            <option value="thisweek">Esta Semana</option>
                                            <option value="thismonth">Este Mês</option>
                                        </select>

                                    </div>

                                </div>

                                <div class="widget-content pt-2 pb-8 d-flex flex-column align-items-center justify-content-center">

                                    <div class="title text-secondary" id="pule">{{$pule["today"][0]}}</div>

                                    <div class="sub-title h6 text-muted">PULES</div>

                                </div>

                                <div class="widget-footer p-4 bg-light row no-gutters align-items-center">

                                    <span class="text-muted">Canceladas:</span>

                                    <span class="ml-2" id="puleCancel">{{$pule["today"][1]}}</span>

                                </div>
                            </div>
                        </div>
                        <!-- / WIDGET 1 -->

                        <!-- WIDGET 2 -->
                        <div class="col-12 col-sm-6 col-xl-3 p-3">

                            <div class="widget widget2 card">

                                <div class="widget-header pl-4 pr-2 row no-gutters align-items-center justify-content-between">

                                    <div class="col">
                                        <span class="h6">Prêmios</span>
                                    </div>

                                    <div class="col">

                                        <select class="h6 custom-select" id="cmbPremios">
                                            <option value="thisweek">Esta Semana</option>
                                            <option value="thismonth">Este Mês</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="widget-content pt-2 pb-8 d-flex flex-column align-items-center justify-content-center">
                                    <div class="title text-danger" id="premios">{{$premios["thisweek"][0]}}</div>
                                    <div class="sub-title h6 text-muted">PREMIADOS</div>
                                </div>

                                <div class="widget-footer p-4 bg-light row no-gutters align-items-center">
                                    <span class="text-muted">Pagos:</span>
                                    <span class="ml-2" id="premiosPagos">{{$premios["thisweek"][1]}}</span>
                                </div>
                            </div>
                        </div>
                        <!-- / WIDGET 2 -->

                        <!-- WIDGET 3 -->
                        <div class="col-12 col-sm-6 col-xl-3 p-3">

                            <div class="widget widget3 card">

                                <div class="widget-header pl-4 pr-2 row no-gutters align-items-center justify-content-between">

                                    <div class="col">
                                        <span class="h6">Bolão</span>
                                    </div>

                                    <div class="col">

                                        <select class="h6 custom-select" id="cmbConcurso">
                                            <option selected="" value="today">Hoje</option>
                                            <option value="thisweek">Esta Semana</option>
                                            <option value="thismonth">Este Mês</option>
                                        </select>

                                    </div>

                                </div>

                                <div class="widget-content pt-2 pb-8 d-flex flex-column align-items-center justify-content-center">
                                    <div class="title text-warning" id="concurso">{{$concurso["today"][0]}}</div>
                                    <div class="sub-title h6 text-muted">APOSTAS</div>
                                </div>

                                <div class="widget-footer p-4 bg-light row no-gutters align-items-center">
                                    <span class="text-muted">Canceladas:</span>
                                    <span class="ml-2" id="concursoCancel">{{$concurso["today"][1]}}</span>
                                </div>
                            </div>
                        </div>
                        <!-- / WIDGET 3 -->

                        <!-- WIDGET 4 -->
                        <div class="col-12 col-sm-6 col-xl-3 p-3">

                            <div class="widget widget4 card">

                                <div class="widget-header pl-4 pr-2 row no-gutters align-items-center justify-content-between">

                                <div class="col">
                                        <span class="h6">Terminais</span>
                                    </div>
                                </div>

                                <div class="widget-content pt-2 pb-8 d-flex flex-column align-items-center justify-content-center">
                                    <div class="title text-info">{{$terminal[0]}}</div>
                                    <div class="sub-title h6 text-muted">TERMINAIS</div>
                                </div>

                                <div class="widget-footer p-4 bg-light row no-gutters align-items-center">
                                    <span class="text-muted">Inativos:</span>
                                    <span class="ml-2">{{$terminal[1]}}</span>
                                </div>
                            </div>
                        </div>
                        <!-- / WIDGET 4 -->
                    </div>
                    <!-- / WIDGET GROUP -->
                </div>
            </div>

        </div>

    </div>
</div>

<script type="text/javascript" src="../assets/js/apps/dashboard/project.js"></script>
<script>
    $(document).ready(function() {
        $("#cmbPule").change(function() {
            var item = $(this).val();
            if(item == "today") {
                $("#pule").html({{$pule["today"][0]}});
                $("#puleCancel").html({{$pule["today"][1]}});
            }
            else if(item == "thisweek") {
                $("#pule").html({{$pule["thisweek"][0]}});
                $("#puleCancel").html({{$pule["thisweek"][1]}});
            }
            else if(item == "thismonth") {
                $("#pule").html({{$pule["thismonth"][0]}});
                $("#puleCancel").html({{$pule["thismonth"][1]}});
            }
        });
        $("#cmbPremios").change(function() {
            var item = $(this).val();
            if(item == "thisweek") {
                $("#premios").html({{$premios["thisweek"][0]}});
                $("#premiosPagos").html({{$premios["thisweek"][1]}});
            }
            else if(item == "thismonth") {
                $("#premios").html({{$premios["thismonth"][0]}});
                $("#premiosPagos").html({{$premios["thismonth"][1]}});
            }
        });
        $("#cmbConcurso").change(function() {
            var item = $(this).val();
            if(item == "today") {
                $("#concurso").html({{$concurso["today"][0]}});
                $("#concursoeCancel").html({{$concurso["today"][1]}});
            }
            else if(item == "thisweek") {
                $("#concurso").html({{$concurso["thisweek"][0]}});
                $("#concursoCancel").html({{$concurso["thisweek"][1]}});
            }
            else if(item == "thismonth") {
                $("#concurso").html({{$concurso["thismonth"][0]}});
                $("#concursoCancel").html({{$concurso["thismonth"][1]}});
            }
        });
    });
</script>

@endsection