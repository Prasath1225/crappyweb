@extends('layouts.app')
@section('title', 'Directory Listing — A05')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header font-monospace small bg-dark text-light">
                    Index of /storage/backups/ <span class="float-end text-muted">Apache/2.4.58</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover font-monospace small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th><th>Last Modified</th><th>Size</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><a href="#">../</a></td><td></td><td>-</td></tr>
                                @foreach($files as $file)
                                <tr>
                                    <td>
                                        @if($file['name'] === 'flag.txt')
                                        <a href="#" onclick="showFlag()" class="text-danger fw-bold">{{ $file['name'] }}</a>
                                        @else
                                        <a href="#">{{ $file['name'] }}</a>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $file['date'] }}</td>
                                    <td class="text-muted">{{ $file['size'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="flagDisplay" class="alert alert-success mt-3" style="display:none;">
                <strong>Contents of flag.txt:</strong><br>
                <code>{{ $flagContent }}</code>
            </div>
            <script>function showFlag() { document.getElementById('flagDisplay').style.display='block'; }</script>
        </div>
    </div>
</div>
@endsection
