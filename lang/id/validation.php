<?php

/*
 * Pesan validasi Bahasa Indonesia untuk aturan yang dipakai aplikasi Campus Waste.
 */
return [
    'after_or_equal' => ':Attribute harus tanggal setelah atau sama dengan :date.',
    'before_or_equal' => ':Attribute tidak boleh melewati :date.',
    'boolean' => ':Attribute harus bernilai ya atau tidak.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'enum' => ':Attribute yang dipilih tidak valid.',
    'exists' => ':Attribute yang dipilih tidak ditemukan atau tidak aktif.',
    'gt' => [
        'numeric' => ':Attribute harus lebih dari :value.',
    ],
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi bila periode kustom dipilih.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',

    'attributes' => [
        'name' => 'nama',
        'type' => 'tipe',
        'location' => 'lokasi',
        'contact_person' => 'penanggung jawab',
        'capacity_kg' => 'kapasitas',
        'code' => 'kode',
        'default_price_per_kg' => 'harga default per kg',
        'phone' => 'telepon',
        'source_id' => 'sumber',
        'collection_point_id' => 'TPS',
        'waste_category_id' => 'kategori sampah',
        'vendor_id' => 'vendor',
        'weight_kg' => 'berat',
        'sorted_kg' => 'berat terpilah',
        'rejected_kg' => 'berat residu',
        'unit_price' => 'harga satuan',
        'collected_at' => 'waktu pengumpulan',
        'sorted_at' => 'waktu pemilahan',
        'transacted_at' => 'waktu transaksi',
        'note' => 'catatan',
        'password' => 'password',
        'from' => 'tanggal mulai',
        'to' => 'tanggal akhir',
    ],
];
