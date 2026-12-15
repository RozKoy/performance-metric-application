<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    // A
    'accepted'       => ':attribute harus diterima.',
    'accepted_if'    => ':attribute harus diterima ketika :other bernilai :value.',
    'active_url'     => ':attribute bukan URL yang valid.',
    'after'          => ':attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => ':attribute harus berupa tanggal setelah atau sama dengan :date.',
    'alpha'          => ':attribute hanya boleh berisi huruf.',
    'alpha_dash'     => ':attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num'      => ':attribute hanya boleh berisi huruf dan angka.',
    'array'          => ':attribute harus berupa array.',

    // B
    'before'          => ':attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => ':attribute harus berupa tanggal sebelum atau sama dengan :date.',
    'between'         => [
        // A
        'array' => ':attribute harus berisi antara :min dan :max item.',
        // F
        'file' => ':attribute harus berukuran antara :min dan :max kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai antara :min dan :max.',
        // S
        'string' => ':attribute harus berisi antara :min dan :max karakter.',
    ],
    'boolean' => ':attribute harus bernilai benar atau salah.',

    // C
    'confirmed'        => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi tidak benar.',

    // D
    'date'           => ':attribute bukan tanggal yang valid.',
    'date_equals'    => ':attribute harus berupa tanggal yang sama dengan :date.',
    'date_format'    => ':attribute tidak cocok dengan format :format.',
    'declined'       => ':attribute harus ditolak.',
    'declined_if'    => ':attribute harus ditolak ketika :other bernilai :value.',
    'different'      => ':attribute dan :other harus berbeda.',
    'digits'         => ':attribute harus berisi :digits digit.',
    'digits_between' => ':attribute harus berisi antara :min dan :max digit.',
    'dimensions'     => ':attribute memiliki dimensi gambar yang tidak valid.',
    'distinct'       => ':attribute memiliki nilai yang duplikat.',

    // E
    'email'     => ':attribute harus berupa alamat email yang valid.',
    'ends_with' => ':attribute harus diakhiri dengan salah satu dari berikut: :values.',
    'enum'      => ':attribute yang dipilih tidak valid.',
    'exists'    => ':attribute yang dipilih tidak valid.',

    // F
    'file'   => ':attribute harus berupa berkas.',
    'filled' => ':attribute harus memiliki nilai.',

    // G
    'gt' => [
        // A
        'array' => ':attribute harus berisi lebih dari :value item.',
        // F
        'file' => ':attribute harus berukuran lebih dari :value kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai lebih dari :value.',
        // S
        'string' => ':attribute harus berisi lebih dari :value karakter.',
    ],
    'gte' => [
        // A
        'array' => ':attribute harus berisi :value item atau lebih.',
        // F
        'file' => ':attribute harus berukuran lebih dari atau sama dengan :value kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai lebih dari atau sama dengan :value.',
        // S
        'string' => ':attribute harus berisi lebih dari atau sama dengan :value karakter.',
    ],

    // I
    'image'    => ':attribute harus berupa gambar.',
    'in'       => ':attribute yang dipilih tidak valid.',
    'in_array' => ':attribute tidak ada di dalam :other.',
    'integer'  => ':attribute harus berupa bilangan bulat.',
    'ip'       => ':attribute harus berupa alamat IP yang valid.',
    'ipv4'     => ':attribute harus berupa alamat IPv4 yang valid.',
    'ipv6'     => ':attribute harus berupa alamat IPv6 yang valid.',

    // J
    'json' => ':attribute harus berupa string JSON yang valid.',

    // L
    'lt' => [
        // A
        'array' => ':attribute harus berisi kurang dari :value item.',
        // F
        'file' => ':attribute harus berukuran kurang dari :value kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai kurang dari :value.',
        // S
        'string' => ':attribute harus berisi kurang dari :value karakter.',
    ],
    'lte' => [
        // A
        'array' => ':attribute tidak boleh berisi lebih dari :value item.',
        // F
        'file' => ':attribute harus berukuran kurang dari atau sama dengan :value kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai kurang dari atau sama dengan :value.',
        // S
        'string' => ':attribute harus berisi kurang dari atau sama dengan :value karakter.',
    ],

    // M
    'mac_address' => ':attribute harus berupa alamat MAC yang valid.',
    'max'         => [
        // A
        'array' => ':attribute tidak boleh berisi lebih dari :max item.',
        // F
        'file' => ':attribute tidak boleh berukuran lebih dari :max kilobyte.',
        // N
        'numeric' => ':attribute tidak boleh bernilai lebih dari :max.',
        // S
        'string' => ':attribute tidak boleh berisi lebih dari :max karakter.',
    ],
    'mimes'     => ':attribute harus berupa berkas berjenis: :values.',
    'mimetypes' => ':attribute harus berupa berkas berjenis: :values.',
    'min'       => [
        // A
        'array' => ':attribute harus berisi minimal :min item.',
        // F
        'file' => ':attribute harus berukuran minimal :min kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai minimal :min.',
        // S
        'string' => ':attribute harus berisi minimal :min karakter.',
    ],
    'multiple_of' => ':attribute harus merupakan kelipatan dari :value.',

    // N
    'not_in'    => ':attribute yang dipilih tidak valid.',
    'not_regex' => 'Format :attribute tidak valid.',
    'numeric'   => ':attribute harus berupa angka.',

    // P
    'password' => [
        'letters' => ':attribute harus berisi minimal satu huruf.',
        'mixed'   => ':attribute harus berisi minimal satu huruf besar dan satu huruf kecil.',
        'numbers' => ':attribute harus berisi minimal satu angka.',
        'symbols' => ':attribute harus berisi minimal satu simbol.',
    ],
    'present'           => ':attribute harus ada.',
    'prohibited'        => ':attribute dilarang.',
    'prohibited_if'     => ':attribute dilarang ketika :other bernilai :value.',
    'prohibited_unless' => ':attribute dilarang kecuali :other ada di :values.',
    'prohibits'         => ':attribute melarang :other untuk ada.',

    // R
    'regex'                => 'Format :attribute tidak valid.',
    'required'             => ':attribute wajib diisi.',
    'required_array_keys'  => ':attribute harus berisi entri untuk: :values.',
    'required_if'          => ':attribute wajib diisi ketika :other bernilai :value.',
    'required_unless'      => ':attribute wajib diisi kecuali :other ada di :values.',
    'required_with'        => ':attribute wajib diisi ketika :values ada.',
    'required_with_all'    => ':attribute wajib diisi ketika :values ada.',
    'required_without'     => ':attribute wajib diisi ketika :values tidak ada.',
    'required_without_all' => ':attribute wajib diisi ketika tidak ada satu pun dari :values.',

    // S
    'same' => ':attribute dan :other harus sama.',
    'size' => [
        // A
        'array' => ':attribute harus berisi :size item.',
        // F
        'file' => ':attribute harus berukuran :size kilobyte.',
        // N
        'numeric' => ':attribute harus bernilai :size.',
        // S
        'string' => ':attribute harus berisi :size karakter.',
    ],
    'starts_with' => ':attribute harus diawali dengan salah satu dari berikut: :values.',
    'string'      => ':attribute harus berupa string.',

    // T
    'timezone' => ':attribute harus berupa zona waktu yang valid.',

    // U
    'unique'   => ':attribute sudah digunakan.',
    'uploaded' => ':attribute gagal diunggah.',
    'url'      => ':attribute harus berupa URL yang valid.',
    'uuid'     => ':attribute harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'already_used' => ':attribute sudah digunakan di :context :value.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'code'                  => 'kode',
        'description'           => 'deskripsi',
        'email'                 => 'alamat email',
        'name'                  => 'nama',
        'parent_id'             => 'unit induk',
        'password'              => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'permissions'           => 'izin',
        'position'              => 'urutan',
        'roles'                 => 'peran',
        'token'                 => 'token reset',
        'unit_level_id'         => 'tingkat unit',
        'units'                 => 'unit',
        'users'                 => 'anggota',
    ],

];
