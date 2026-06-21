<?php

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session()->get('role') === 'admin';
    }
}

if (! function_exists('is_operator')) {
    function is_operator(): bool
    {
        return session()->get('role') === 'operator';
    }
}

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        if (! session()->get('logged_in')) {
            return null;
        }

        return [
            'id'       => session()->get('user_id'),
            'nama'     => session()->get('nama'),
            'username' => session()->get('username'),
            'role'     => session()->get('role'),
        ];
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'menunggu'  => 'secondary',
            'sebagian'  => 'warning',
            'selesai'   => 'success',
            'lolos'     => 'success',
            'tolak'     => 'danger',
            'baik'      => 'success',
            'rusak'     => 'danger',
            'picking'   => 'info',
            'packing'   => 'primary',
            'dikirim'   => 'success',
            'proses'    => 'warning',
        ];

        $color = $map[$status] ?? 'secondary';

        return '<span class="badge bg-' . $color . '">' . ucfirst($status) . '</span>';
    }
}
