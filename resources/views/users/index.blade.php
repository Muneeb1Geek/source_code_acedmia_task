@extends('layouts.sb-admin')

@section('title', 'Users')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Users</h1>
        @can('users.import')
            <button type="button" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"
                    data-toggle="modal" data-target="#importUsersModal">
                <i class="fas fa-file-import fa-sm text-white-50"></i> Import Users
            </button>
        @endcan
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Users</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group">
                        <input type="text" id="userSearchInput" class="form-control"
                               placeholder="Search by name or email…" autocomplete="off">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search fa-sm"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        @include('users._rows', ['users' => $users, 'startIndex' => $startIndex])
                    </tbody>
                </table>

                <nav class="mt-3">
                    <ul class="pagination justify-content-end mb-0">
                        <li id="usersPrevItem" class="page-item {{ $users->previousCursor() ? '' : 'disabled' }}">
                            <a id="usersPrevLink" class="page-link" href="#" role="button">Previous</a>
                        </li>
                        <li id="usersNextItem" class="page-item {{ $users->nextCursor() ? '' : 'disabled' }}">
                            <a id="usersNextLink" class="page-link" href="#" role="button">Next</a>
                        </li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>

    <!-- Import Users Modal -->
    <div class="modal fade" id="importUsersModal" tabindex="-1" role="dialog" aria-labelledby="importUsersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importUsersModalLabel">Import Users</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Your import file must be a <strong>CSV</strong> with the following columns in this exact order. Every imported user is assigned the <span class="badge badge-primary">user</span> role.</p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-3">
                            <thead class="thead-light">
                                <tr>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>password</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Doe</td>
                                    <td>john.doe@example.com</td>
                                    <td>Password123</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="form-group mb-3">
                        <label for="importFile" class="font-weight-bold">Select CSV file to import</label>
                        <input type="file" id="importFile" accept=".csv,text/csv" class="form-control-file">
                        <small class="form-text text-muted">Large files are uploaded in chunks — supports up to ~100,000 rows.</small>
                    </div>

                    <div id="importUploadWrap" class="mb-2 d-none">
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Uploading file…</span>
                            <span id="importUploadPct">0%</span>
                        </div>
                        <div class="progress" style="height: 18px;">
                            <div id="importUploadBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>

                    <div id="importProcessWrap" class="mb-2 d-none">
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Importing users…</span>
                            <span id="importProcessCount">0 / 0</span>
                        </div>
                        <div class="progress" style="height: 18px;">
                            <div id="importProcessBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                    </div>

                    <div id="importResult" class="d-none"></div>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('users.template') }}" class="btn btn-outline-primary mr-auto">
                        <i class="fas fa-download fa-sm mr-1"></i> Download CSV Template
                    </a>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" id="importStartBtn" class="btn btn-primary">
                        <i class="fas fa-file-import fa-sm mr-1"></i> Import
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const CHUNK_SIZE = 1024 * 1024; // 1MB — keeps each request under the 2MB upload limit
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const fileInput   = document.getElementById('importFile');
    const startBtn    = document.getElementById('importStartBtn');
    const uploadWrap  = document.getElementById('importUploadWrap');
    const uploadBar   = document.getElementById('importUploadBar');
    const uploadPct   = document.getElementById('importUploadPct');
    const procWrap    = document.getElementById('importProcessWrap');
    const procBar     = document.getElementById('importProcessBar');
    const procCount   = document.getElementById('importProcessCount');
    const resultBox   = document.getElementById('importResult');

    const routes = {
        chunk: "{{ route('users.import.chunk') }}",
        start: "{{ route('users.import.start') }}",
        progress: "{{ url('users/import') }}",
    };

    function randomId() {
        return 'imp-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
    }

    function reset() {
        uploadWrap.classList.add('d-none');
        procWrap.classList.add('d-none');
        resultBox.classList.add('d-none');
        resultBox.innerHTML = '';
        uploadBar.style.width = '0%';
        procBar.style.width = '0%';
        uploadPct.textContent = '0%';
        procCount.textContent = '0 / 0';
    }

    function fmt(n) { return Number(n || 0).toLocaleString(); }

    async function uploadChunks(file, uploadId) {
        const total = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
        uploadWrap.classList.remove('d-none');

        for (let index = 0; index < total; index++) {
            const blob = file.slice(index * CHUNK_SIZE, (index + 1) * CHUNK_SIZE);
            const form = new FormData();
            form.append('upload_id', uploadId);
            form.append('index', index);
            form.append('total', total);
            form.append('chunk', blob, 'chunk');

            const res = await fetch(routes.chunk, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: form,
            });
            if (!res.ok) throw new Error('Upload failed on chunk ' + (index + 1));

            const pct = Math.round(((index + 1) / total) * 100);
            uploadBar.style.width = pct + '%';
            uploadPct.textContent = pct + '%';
        }
    }

    async function startImport(uploadId) {
        const form = new FormData();
        form.append('upload_id', uploadId);
        const res = await fetch(routes.start, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: form,
        });
        if (!res.ok) throw new Error('Could not start the import.');
        const data = await res.json();
        return data.import_id;
    }

    function pollProgress(importId) {
        procWrap.classList.remove('d-none');

        const timer = setInterval(async () => {
            let data;
            try {
                const res = await fetch(routes.progress + '/' + encodeURIComponent(importId) + '/progress', {
                    headers: { 'Accept': 'application/json' },
                });
                data = await res.json();
            } catch (e) {
                return; // transient error — keep polling
            }

            const total = data.total || 0;
            const processed = data.processed || 0;
            const pct = total > 0 ? Math.round((processed / total) * 100) : (data.status === 'done' ? 100 : 0);
            procBar.style.width = pct + '%';
            procCount.textContent = fmt(processed) + ' / ' + fmt(total);

            if (data.status === 'done') {
                clearInterval(timer);
                procBar.classList.remove('progress-bar-striped', 'progress-bar-animated');
                resultBox.className = 'alert alert-success';
                resultBox.innerHTML = '<strong>Import complete.</strong> Imported ' + fmt(data.imported) +
                    ', skipped ' + fmt(data.skipped) + '. ' +
                    '<a href="{{ route('users.index') }}" class="alert-link">Reload list</a>.';
                startBtn.disabled = false;
            } else if (data.status === 'failed') {
                clearInterval(timer);
                resultBox.className = 'alert alert-danger';
                resultBox.textContent = 'Import failed: ' + (data.error || 'unknown error');
                startBtn.disabled = false;
            }
        }, 1000);
    }

    startBtn.addEventListener('click', async function () {
        const file = fileInput.files[0];
        if (!file) {
            resultBox.className = 'alert alert-warning';
            resultBox.textContent = 'Please choose a CSV file first.';
            resultBox.classList.remove('d-none');
            return;
        }

        reset();
        startBtn.disabled = true;
        const uploadId = randomId();

        try {
            await uploadChunks(file, uploadId);
            const importId = await startImport(uploadId);
            pollProgress(importId);
        } catch (err) {
            resultBox.className = 'alert alert-danger';
            resultBox.textContent = err.message || 'Something went wrong during import.';
            resultBox.classList.remove('d-none');
            startBtn.disabled = false;
        }
    });
})();
</script>
@endpush

@push('scripts')
<script>
(function () {
    const listUrl = "{{ route('users.list') }}";

    const tbody       = document.getElementById('usersTableBody');
    const prevItem    = document.getElementById('usersPrevItem');
    const nextItem    = document.getElementById('usersNextItem');
    const prevLink    = document.getElementById('usersPrevLink');
    const nextLink    = document.getElementById('usersNextLink');
    const searchInput = document.getElementById('userSearchInput');

    // Cursors for the page currently shown. Kept in JS only — the URL never changes.
    let prevCursor = @json($users->previousCursor()?->encode());
    let nextCursor = @json($users->nextCursor()?->encode());
    let currentSearch = '';
    let loading = false;

    function setEnabled(item, enabled) {
        item.classList.toggle('disabled', !enabled);
    }

    function buildUrl(cursor) {
        const params = new URLSearchParams();
        if (currentSearch) params.set('q', currentSearch);
        if (cursor) params.set('cursor', cursor);
        const qs = params.toString();
        return qs ? listUrl + '?' + qs : listUrl;
    }

    // cursor === null loads the first page (used by search); a cursor pages within it.
    async function load(cursor) {
        if (loading) return;
        loading = true;
        setEnabled(prevItem, false);
        setEnabled(nextItem, false);

        try {
            const res = await fetch(buildUrl(cursor), { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Request failed');
            const data = await res.json();

            tbody.innerHTML = data.html;
            prevCursor = data.prevCursor;
            nextCursor = data.nextCursor;
        } catch (e) {
            // Leave the current page in place on error.
        } finally {
            loading = false;
            setEnabled(prevItem, !!prevCursor);
            setEnabled(nextItem, !!nextCursor);
        }
    }

    prevLink.addEventListener('click', function (e) {
        e.preventDefault();
        if (prevCursor) load(prevCursor);
    });

    nextLink.addEventListener('click', function (e) {
        e.preventDefault();
        if (nextCursor) load(nextCursor);
    });

    let searchTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            currentSearch = searchInput.value.trim();
            load(null); // reset to the first page of the filtered set
        }, 300);
    });
})();
</script>
@endpush
