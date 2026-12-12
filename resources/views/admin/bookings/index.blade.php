@extends('layouts.admin')

@section('title', 'Kelola Reservasi Konsultasi — Admin FemCare')
@section('page_title', 'Jadwal Konsultasi')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-slate-900">Daftar Seluruh Reservasi Pasien</h3>
            <p class="text-xs text-slate-500">Ubah status reservasi, dan masukkan diagnosis atau anjuran medis dokter/bidan.</p>
        </div>
        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-3 py-1.5 rounded-xl">{{ $bookings->total() }} Reservasi</span>
    </div>

    <div class="space-y-4">
        @foreach($bookings as $b)
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg">
                            {{ $b->booking_code }}
                        </span>
                        <span class="text-xs font-bold text-slate-900 text-sm">{{ $b->patient_name }} ({{ $b->patient_phone }})</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $b->consultation_type === 'online' ? 'bg-purple-100 text-purple-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $b->consultation_type === 'online' ? 'Telemedis Online' : 'Klinik Tatap Muka' }}
                        </span>

                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $b->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($b->status === 'completed' ? 'bg-slate-100 text-slate-700' : ($b->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')) }}">
                            {{ $b->status }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 font-semibold block">Dokter / Bidan:</span>
                        <strong class="text-slate-900 text-sm block mt-0.5">{{ $b->expert->name }}</strong>
                        <span class="text-slate-500">{{ $b->expert->clinic_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block">Tanggal & Waktu:</span>
                        <strong class="text-slate-900 block mt-0.5">{{ \Carbon\Carbon::parse($b->booking_date)->isoFormat('dddd, D MMMM Y') }}</strong>
                        <span class="text-slate-500">{{ $b->booking_time }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold block">Catatan Pasien:</span>
                        <p class="text-slate-700 italic mt-0.5">{{ $b->patient_notes ?: 'Tidak ada catatan.' }}</p>
                    </div>
                </div>

                @if($b->test_result_summary)
                    <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-900">
                        <strong>Lampiran Hasil Tes Kecocokan KB:</strong>
                        <p class="mt-0.5">{{ $b->test_result_summary }}</p>
                    </div>
                @endif

                <!-- Inline Update Form for Diagnosis & Status -->
                <form action="{{ route('admin.bookings.update', $b->id) }}" method="POST" class="pt-3 border-t border-slate-100 space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Ubah Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-rose-500">
                                <option value="pending" {{ $b->status === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                <option value="confirmed" {{ $b->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi (Confirmed)</option>
                                <option value="completed" {{ $b->status === 'completed' ? 'selected' : '' }}>Selesai Dilaksanakan (Completed)</option>
                                <option value="cancelled" {{ $b->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Diagnosis Dokter / Bidan</label>
                            <input type="text" name="doctor_diagnosis" value="{{ $b->doctor_diagnosis }}" placeholder="Hasil evaluasi kondisi pasien..."
                                class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Resep / Anjuran Tindakan</label>
                            <div class="flex gap-2">
                                <input type="text" name="doctor_prescription" value="{{ $b->doctor_prescription }}" placeholder="Resep atau jadwal rujukan..."
                                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-xs transition shrink-0 cursor-pointer">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
