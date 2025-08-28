@extends('zoho-sync::layout')
@section('content')
    <div class="container py-5">
        <div class="card card-list p-4">
            <div class="card-body">
                <h3 class="text-center mb-4">📄 Tất cả Form Zoho và bảng con</h3>

                <div class="mb-3 text-end">
                    <a href="{{ route('zoho.sections.create') }}" class="btn btn-primary">
                        ➕ Thêm mới Form & Section
                    </a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Form Display</th>
                            <th>Form Link Name</th>
                            <th>Form Zoho ID</th>
                            <th>Bảng con (sections)</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($forms as $index => $form)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $form->display_name }}</td>
                                <td>{{ $form->form_link_name }}</td>
                                <td>{{ $form->form_zoho_id }}</td>
                                <td>
                                    @foreach ($form->sections as $section)
                                        <div>
                                            🔹 {{ $section->display_name }}
                                            <small class="text-muted">(label: {{ $section->section_label }}, table:
                                                {{ $section->custom_table ?? 'auto' }})</small>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ route('zoho.sections.edit', $form->id) }}" class="btn btn-sm btn-warning">✏️
                                        Sửa</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Chưa có form nào được cấu hình.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection

