@extends('layouts.app')

@section('content')
<div class="right_col" role="main">
	<div class="">
		<div class="page-title">
			<div class="title_left">
				<h3>Edit Data User</h3>
			</div>

			<div class="clearfix"></div>

			<div class="x_panel">

				 @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
				<div class="x_content">
					<form action="{{ route('admin.user.update', $user->id) }}" method="POST">
						@csrf
						@method('PUT')

						<div class="form-group">
							<label>Nama</label>
							<input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
						</div>

						<div class="form-group">
							<label>Password</label>
								<input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
						</div>

						<div class="form-group">
							<label>Role</label>
							<select name="role" class="form-control">
								@foreach(['admin','petugas','peminjam'] as $role)
									<option value="{{ $role }}"
										{{ $user->hasRole($role) ? 'selected' : '' }}>
										{{ ucfirst($role) }}
									</option>
								@endforeach
							</select>
						</div>


				

						

						<button type="submit" class="btn btn-success">Simpan Perubahan</button>
						<a href="{{ route('admin.manajamenuser') }}" class="btn btn-secondary">Kembali</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
