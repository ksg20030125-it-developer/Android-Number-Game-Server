<?php
$path = Request::path();
?>
@if(Auth::check() && (Auth::user()->super=='S' || Auth::user()->super=='M'))
    <aside id="aside" class="aside aside-left" data-fuse-bar="aside" data-fuse-bar-media-step="md" data-fuse-bar-position="left">
        <div class="aside-content-wrapper">

            <div class="aside-content bg-primary-700 text-auto">

                <div class="aside-toolbar ripple" >

                    <div class="logo" onclick="window.location='{{ url("/") }}'">
                        <span class="logo-icon">L</span>
                        <span class="logo-text">Loto+</span>
                    </div>

                    <button id="toggle-fold-aside-button" type="button" class="btn btn-icon d-none d-lg-block" data-fuse-aside-toggle-fold>
                        <i class="icon icon-backburger"></i>
                    </button>

                </div>

                <ul class="nav flex-column custom-scrollbar" id="sidenav" data-children=".nav-item">
                    <li class="subheader">
                        <span>Programas</span>
                    </li>
                    
                    <li class="nav-item" role="tab" id="heading-cadastro">

                        <a class="nav-link ripple with-arrow {{ !preg_match('(usuarios*|terminais*|tiposAposta*|concursos*|cotacoes*|pules*|programas*|mensagens*|lojas*)', $path) ? 'collapsed' : '' }}" data-toggle="collapse" data-target="#collapse-cadastro" href="#" aria-expanded="{{ preg_match('(usuarios*|terminais*|tiposAposta*|concursos*|cotacoes*|pules*|programas*|mensagens*|lojas*)', $path) ? 'true' : 'false' }}" aria-controls="collapse-cadastro">

                            <i class="icon s-4 icon-tile-four"></i>

                            <span>Cadastro</span>
                        </a>
                        <ul id="collapse-cadastro" class="collapse {{ preg_match('(usuarios*|terminais*|tiposAposta*|concursos*|cotacoes*|pules*|programas*|mensagens*|lojas*)', $path) ? 'show' : '' }}" role="tabpanel" aria-labelledby="heading-cadastro" data-children=".nav-item">
                            
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(usuarios*)', $path) ? 'active' : '' }}" href="/usuarios" data-url="usuarios">
                                    <i class="icon s-4 icon-account-box"></i>
                                    <span>Usuários</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(terminais*)', $path) ? 'active' : '' }}" href="/terminais" data-url="terminais">
                                    <i class="icon s-4 icon-cellphone-android"></i>
                                    <span>Terminais</span>
                                </a>
                            </li>
                            @if(Auth::user()->super=='S')
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(tiposAposta*)', $path) ? 'active' : '' }}" href="/tiposAposta" data-url="tiposAposta">
                                    <i class="icon s-4 icon-cards"></i>
                                    <span>Tipos de aposta</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(concursos*)', $path) ? 'active' : '' }}" href="/concursos" data-url="concursos">
                                    <i class="icon s-4 icon-trophy-variant-outline"></i>
                                    <span>Concursos</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(cotacoes*)', $path) ? 'active' : '' }}" href="/cotacoes" data-url="cotacoes">
                                    <i class="icon s-4 icon-coin"></i>
                                    <span>Cotações</span>
                                </a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(pules*)', $path) ? 'active' : '' }}" href="/pules" data-url="pules">
                                    <i class="icon s-4 icon-ticket-star"></i>
                                    <span>Pules</span>
                                </a>
                            </li>
                            @if(Auth::user()->super=='S')
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(lojas*)', $path) ? 'active' : '' }}" href="/lojas" data-url="lojas">
                                    <i class="icon   s-4 icon-store"></i>
                                    <span>Lojas</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link ripple {{ preg_match('(resultados*)', $path) ? 'active' : '' }}" href="/resultados" data-url="mensagens">
                                    <i class="icon s-4 icon-comment-text"></i>
                                    <span>Resultados</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    <li class="subheader">
                        <span>Relatórios</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ripple {{ preg_match('(movimentacoes*)', $path) ? 'active' : '' }}" href="/movimentacoes" data-url="movimentacoes">
                            <i class="icon s-4 icon-magnify"></i>
                            <span>Movimentações</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
@endif