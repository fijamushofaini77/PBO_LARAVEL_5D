@extends('layouts.app')

@section('header_title', 'Ubah Pengingat')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-[#f3e3e6] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#f3e3e6] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Form Ubah Pengingat</h3>
                </div>
                <a href="{{ route('reminders.index') }}" class="btn-pink-outline">
                    <i data-lucide="circle-arrow-left" class="size-3.5"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="p-6">
                <form action="{{ route('reminders.update', $reminder) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="type" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Jenis Pengingat <span class="text-rose-500">*</span>
                        </label>
                        <select id="type" name="type" class="w-full shadcn-input @error('type') border-red-500 @enderror">
                            <option value="period_soon" @selected(old('type', $reminder->type->value) === 'period_soon')>Haid Segera Datang</option>
                            <option value="fertile" @selected(old('type', $reminder->type->value) === 'fertile')>Masa Subur / Ovulasi</option>
                            <option value="pill" @selected(old('type', $reminder->type->value) === 'pill')>Minum Obat / Vitamin</option>
                            <option value="daily_log" @selected(old('type', $reminder->type->value) === 'daily_log')>Catat Log Harian Flo</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="medication_id" class="block text-sm font-medium text-zinc-800 mb-1.5">
                            Terkait Obat (Opsional)
                        </label>
                        <select id="medication_id" name="medication_id" class="w-full shadcn-input">
                            <option value="">-- Tanpa Obat Khusus --</option>
                            @foreach ($medications as $med)
                                <option value="{{ $med->id }}" @selected(old('medication_id', $reminder->medication_id) == $med->id)>{{ $med->name }} ({{ $med->dosage }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="remind_at" class="block text-sm font-medium text-zinc-800 mb-1.5">
                                Jam Alarm <span class="text-rose-500">*</span>
                            </label>
                            <input type="time"
                                   id="remind_at"
                                   name="remind_at"
                                   value="{{ old('remind_at', \Carbon\Carbon::parse($reminder->remind_at)->format('H:i')) }}"
                                   class="w-full shadcn-input @error('remind_at') border-red-500 @enderror" />
                            @error('remind_at')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="days_before" class="block text-sm font-medium text-zinc-800 mb-1.5">
                                Hari Sebelum (H-...)
                            </label>
                            <input type="number"
                                   id="days_before"
                                   name="days_before"
                                   value="{{ old('days_before', $reminder->days_before) }}"
                                   min="0" max="10"
                                   class="w-full shadcn-input" />
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   id="is_enabled"
                                   name="is_enabled"
                                   value="1"
                                   class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500 border-zinc-300"
                                   @checked(old('is_enabled', $reminder->is_enabled)) />
                            <span class="text-xs font-semibold text-zinc-800">Aktifkan Pengingat Ini</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-zinc-100 flex items-center justify-end gap-2.5">
                        <a href="{{ route('reminders.index') }}" class="btn-ghost">Batal</a>
                        <button type="submit" class="btn-pink-primary">
                            <i data-lucide="save" class="size-3.5 lu-anim lu-pop"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

