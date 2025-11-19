<nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
    <div class="container-fluid">
        {{-- Logo/Brand dell'applicazione --}}
        <a class="navbar-brand" href="{{ route('homepage') }}">Presto.it</a>

        {{-- Toggler per mobile/schermi piccoli --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                {{-- Link Home fisso --}}
                <li class="nav-item">
                    {{-- L'attributo 'active' o 'aria-current' andrebbe gestito con una logica @if per evidenziare la pagina corrente --}}
                    <a class="nav-link" aria-current="page" href="{{ route('homepage') }}">Home</a>
                </li>

                {{-- LINK TUTTI GLI ARTICOLI --}}
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('article.index') }}">
                            {{ __('ui.allArticles') }}
                        </a>
                    </li>

                {{-- DROPDOWN CATEGORIE AGGIORNATO CON ROUTE CORRETTO --}}
                <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{ __('ui.categories') }}
                        </a>
                    <ul class="dropdown-menu">
                        {{-- Cicla sulle categorie passate alla vista --}}
                        @foreach ($categories as $category)
                            <li><a class="dropdown-item"
                                    href="{{ route('byCategory', ['category' => $category]) }}">{{ $category->name }}</a>
                            </li>
                            {{-- Aggiunge un separatore tra gli elementi, tranne l'ultimo --}}
                            @if (!$loop->last)
                                <hr class="dropdown-divider">
                            @endif
                        @endforeach
                    </ul>
                </li>
                {{-- FINE DROPDOWN CATEGORIE --}}
            </ul>

            {{-- ELEMENTI ALLINEATI A DESTRA (es. Utente e Lingue) --}}
            <ul class="navbar-nav ms-auto">

                {{-- BLOCCO GESTIONE LINGUA --}}
                <li class="nav-item d-flex align-items-center me-3">
                    <x-locale lang="it" />
                    <x-locale lang="en" />
                    <x-locale lang="es" />
                </li>
                {{-- FINE BLOCCO GESTIONE LINGUA --}}

                @auth
                    {{-- LOGICA PER UTENTE AUTENTICATO --}}

                    {{-- LINK ZONA REVISORE (Visibile solo se l'utente è revisore) --}}
                    @if (Auth::user()->is_revisor)
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-success btn-sm position-relative w-sm-25 me-2"
                                href="{{ route('revisor.index') }}">Zona revisore
                                {{-- Badge per il conteggio degli articoli da revisionare --}}
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ \App\Models\Article::toBeRevisedCount() }}
                                </span>
                            </a>
                        </li>
                    @endif
                    {{-- FINE ZONA REVISORE --}}

                    {{-- Dropdown per Utente Autenticato --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Ciao, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            {{-- LINK CREA ARTICOLO --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('create.article') }}">Crea Articolo</a>
                            </li>

                            {{-- Separatore e Logout --}}
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">Logout</a>
                            </li>
                        </ul>
                        {{-- Form di Logout nascosto, necessario per l'invio POST --}}
                        <form action="{{ route('logout') }}" method="post" class="d-none" id="form-logout">@csrf</form>
                    </li>
                @else
                    {{-- LOGICA PER UTENTE OSPITE (NON autenticato) --}}

                    {{-- Dropdown per Utente Ospite --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Ciao, utente!
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            {{-- LOGIN --}}
                                <li>
                                    <a class="dropdown-item" href="{{ route('login') }}">
                                        {{ __('ui.login') }}
                                    </a>
                                </li>                           

                             <li>
                                <hr class="dropdown-divider">
                            </li>
                                {{-- REGISTRATI --}}
                            <li><a class="dropdown-item" href="{{ route('register') }}">
                               {{ __('ui.register') }} </a></li>

                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>