@extends('zoho-sync::layout')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">
        {{ isset($form) ? '✏️ Cập nhật Form Zoho & Sections' : '➕ Thêm mới Form Zoho & Sections' }}
    </h2>

    <form method="POST" action="{{ isset($form) ? route('zoho.sections.update', $form->id) : route('zoho.sections.store') }}">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Form Zoho ID</label>
                <input type="text" name="form_zoho_id" class="form-control" value="{{ $form->form_zoho_id ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tên hiển thị</label>
                <input type="text" name="display_name" class="form-control" value="{{ $form->display_name ?? '' }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Form Link Name</label>
                <input type="text" name="form_link_name" class="form-control" value="{{ $form->form_link_name ?? '' }}" required>
            </div>
        </div>

        <hr>
        <h5>📄 Danh sách Section</h5>

        <div id="section-container">
            @if(isset($form) && $form->sections)
                @foreach ($form->sections as $index => $section)
                    <div class="row section-item mb-3" data-section-id="{{ $section->id }}">
                        <div class="col-md-5">
                            <input type="text" name="sections[{{ $index }}][section_label]" class="form-control mb-1" value="{{ $section->section_label }}" placeholder="Label (từ Zoho)">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="sections[{{ $index }}][display_name]" class="form-control mb-1" value="{{ $section->display_name }}" placeholder="Tên hiển thị">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            @if(isset($section->id))
                                <form method="POST" action="{{ route('zoho.sections.destroy', $section->id) }}" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa section này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Xóa section">
                                        🗑️
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-outline-danger btn-sm ms-1" onclick="removeSection(this)" title="Xóa section khỏi form (chưa lưu)">
                                    🗑️
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="row section-item mb-3">
                    <div class="col-md-5">
                        <input type="text" name="sections[0][section_label]" class="form-control mb-1" placeholder="Label (từ Zoho)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="sections[0][display_name]" class="form-control mb-1" placeholder="Tên hiển thị">
                    </div>
                    <div class="col-md-2 d-flex align-items-center">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeSection(this)" title="Xóa section khỏi form (chưa lưu)">
                            🗑️
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addSection()">➕ Thêm section</button>

        <div>
            <button class="btn btn-success">
                {{ isset($form) ? '💾 Cập nhật' : '💾 Lưu form & section' }}
            </button>
        </div>
    </form>
</div>

<script>
    let sectionIndex = {{ isset($form) && $form->sections ? count($form->sections) : 1 }};
    function addSection() {
        const container = document.getElementById('section-container');
        const html = `
            <div class="row section-item mb-3">
                <div class="col-md-5">
                    <input type="text" name="sections[${sectionIndex}][section_label]" class="form-control mb-1" placeholder="Label (từ Zoho)">
                </div>
                <div class="col-md-5">
                    <input type="text" name="sections[${sectionIndex}][display_name]" class="form-control mb-1" placeholder="Tên hiển thị">
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeSection(this)" title="Xóa section khỏi form (chưa lưu)">
                        🗑️
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        sectionIndex++;
    }

    function removeSection(btn) {
        const row = btn.closest('.section-item');
        if (row) {
            row.remove();
        }
    }
</script>
@endsection
