@extends('dashboard.staff-layout')

@section('title', 'Edit Profile')

@section('content')
@if (session('success'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

@if (session('error'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-semibold text-dark">Edit Profile</h4>
                <p class="text-muted mb-0">Perbarui informasi akun Anda</p>
            </div>
            <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h5 class="card-title mb-0 fw-semibold">Form Edit Profile</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Terjadi kesalahan!</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" id="editProfileForm">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                            <div class="form-text">Role tidak dapat diubah</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Bergabung Sejak</label>
                            <input type="text" class="form-control" value="{{ $user->created_at->format('d M Y H:i') }}" readonly>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="mb-3">Ubah Password (Opsional)</h6>
                    <p class="text-muted mb-3">Kosongkan jika tidak ingin mengubah password</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="current_password" class="form-label">Password Lama</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                   id="current_password" name="current_password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" minlength="8">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control"
                                   id="password_confirmation" name="password_confirmation" minlength="8">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-text">
                                <strong>Ketentuan Password:</strong><br>
                                • Minimal 8 karakter<br>
                                • Kombinasi huruf dan angka<br>
                                • Tidak boleh sama dengan password lama
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Informasi Keamanan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="mb-2">Tips Keamanan:</h6>
                    <ul class="list-unstyled text-muted small">
                        <li>• Gunakan password yang kuat</li>
                        <li>• Jangan bagikan password dengan siapapun</li>
                        <li>• Logout setelah selesai menggunakan sistem</li>
                        <li>• Laporkan aktivitas mencurigakan</li>
                    </ul>
                </div>
                <div class="mb-3">
                    <h6 class="mb-2">Status Akun:</h6>
                    <div class="d-flex align-items-center">
                        <div class="status-indicator bg-success me-2"></div>
                        <span class="text-success">Aktif</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="card-title mb-0 fw-semibold">Riwayat Perubahan</h6>
            </div>
            <div class="card-body">
                <div class="timeline-small">
                    <div class="timeline-item-small">
                        <div class="timeline-marker-small bg-primary"></div>
                        <div class="timeline-content-small">
                            <small class="text-muted">Akun dibuat</small>
                            <div class="fw-semibold">{{ $user->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="timeline-item-small">
                        <div class="timeline-marker-small bg-success"></div>
                        <div class="timeline-content-small">
                            <small class="text-muted">Login terakhir</small>
                            <div class="fw-semibold">{{ $user->updated_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editProfileForm');
    const submitBtn = document.getElementById('submitBtn');
    const passwordField = document.getElementById('password');
    const currentPasswordField = document.getElementById('current_password');

    form.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
    });

    // Validate password fields
    passwordField.addEventListener('input', function() {
        const password = this.value;
        const currentPassword = currentPasswordField.value;

        if (password && !currentPassword) {
            currentPasswordField.setCustomValidity('Password lama harus diisi untuk mengubah password');
        } else {
            currentPasswordField.setCustomValidity('');
        }

        if (password && password.length < 8) {
            this.setCustomValidity('Password minimal 8 karakter');
        } else {
            this.setCustomValidity('');
        }
    });

    currentPasswordField.addEventListener('input', function() {
        const password = passwordField.value;
        const currentPassword = this.value;

        if (password && !currentPassword) {
            this.setCustomValidity('Password lama harus diisi untuk mengubah password');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endsection

@section('styles')
<style>
.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.timeline-small {
    position: relative;
    padding-left: 20px;
}

.timeline-small::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 0;
    bottom: 0;
    width: 1px;
    background: #e9ecef;
}

.timeline-item-small {
    position: relative;
    margin-bottom: 15px;
}

.timeline-marker-small {
    position: absolute;
    left: -12px;
    top: 3px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.timeline-content-small {
    padding-left: 10px;
}
</style>
@endsection
