<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ url('/capaian/kpi') }}">{{ config('app.name') }}</a>
            @auth
                <div class="d-flex align-items-center gap-3 text-white">
                    @if (auth()->user()->isAdmin())
                        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill bg-danger">
                                Notifikasi: {{ $unreadCount }}
                            </span>
                            @if ($unreadCount > 0)
                                <form action="{{ route('notifikasi.baca') }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="btn btn-sm btn-warning">Tandai semua dibaca</button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <div class="d-flex align-items-center gap-2">
                        @if (auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="32" height="32" alt="avatar" referrerpolicy="no-referrer">
                        @endif
                        <span class="small">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="ms-2 m-0">
                            @csrf
                            <button class="btn btn-sm btn-light">Logout</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        @if ($user->avatar)
                            <img src="{{ $user->avatar }}" class="rounded-circle mb-3" width="80" height="80" alt="avatar" referrerpolicy="no-referrer">
                        @endif
                        <h5 class="mb-0">{{ $user->name }}</h5>
                        <p class="text-muted mb-2">{{ $user->email }}</p>
                        <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'secondary' }} mb-3">{{ $user->level }}</span>
                        <div>
                            <a href="{{ url('/capaian/kpi') }}" class="btn btn-sm btn-primary w-100">Buka Daftar KPI</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <strong>Notifikasi</strong>
                        @if ($user->unreadNotifications->count())
                            <form action="{{ route('notifikasi.baca') }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
                            </form>
                        @endif
                    </div>
                    <ul class="list-group list-group-flush">
                        @forelse ($notifikasi as $n)
                            <li class="list-group-item d-flex justify-content-between {{ $n->read_at ? '' : 'fw-semibold' }}">
                                <span>{{ $n->data['pesan'] }}</span>
                                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada notifikasi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </main>
</body>
</html>