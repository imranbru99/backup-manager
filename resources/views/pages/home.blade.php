@extends('layouts.app')

@section('title', 'Backupdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Backupdesk</h1>
        <p>Backupdesk logs a backup job, the target, the result, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Backups</a>
        </div>
        <ul><li><strong>Job</strong> — stored on each Backup Manager record.</li><li><strong>Target</strong> — stored on each Backup Manager record.</li><li><strong>Succeeded</strong> — stored on each Backup Manager record.</li><li><strong>Ran</strong> — stored on each Backup Manager record.</li></ul>
    </div>
</section>
@endsection
