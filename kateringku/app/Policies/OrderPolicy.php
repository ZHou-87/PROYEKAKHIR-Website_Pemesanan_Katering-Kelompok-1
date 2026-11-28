<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Hanya customer atau staf validasi-pesanan yang boleh melihat daftar pesanan.
     * Mencegah BFLA: admin/owner tidak boleh mengakses riwayat pesanan customer.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('customer') || $user->can('validasi-pesanan');
    }

    /**
     * Anti-IDOR: bandingkan int secara ketat agar tidak ada type-juggling bypass.
     */
    public function view(User $user, Order $order): bool
    {
        return (int) $user->id === (int) $order->user_id || $user->can('validasi-pesanan');
    }

    /**
     * Hanya customer yang boleh membuat pesanan (BFLA: admin/owner diblokir).
     */
    public function create(User $user): bool
    {
        return $user->hasRole('customer');
    }

    /**
     * Anti-IDOR: hanya customer pemilik pesanan yang boleh membayar.
     */
    public function pay(User $user, Order $order): bool
    {
        return $user->hasRole('customer') && (int) $user->id === (int) $order->user_id;
    }

    /**
     * Anti-IDOR: customer pemilik atau staf validasi boleh membatalkan.
     */
    public function cancel(User $user, Order $order): bool
    {
        return ((int) $user->id === (int) $order->user_id && $user->hasRole('customer'))
            || $user->can('validasi-pesanan');
    }

    /**
     * Hanya staf dengan permission validasi-pesanan (admin/owner).
     */
    public function validate(User $user, Order $order): bool
    {
        return $user->can('validasi-pesanan');
    }
}
