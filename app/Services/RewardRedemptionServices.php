<?php

namespace App\Services;

use App\Models\PointHistori;
use App\Models\Reward;
use App\Models\RewardRedemption;
use Illuminate\Support\Facades\DB;

class RewardRedemptionServices
{

    public function handleUpdate(RewardRedemption $redemption)
    {
        DB::transaction(function () use ($redemption) {

            // STATUS JADI SENT
            if (
                $redemption->isDirty('status') &&
                $redemption->status === 'sent'
            ) {
                $this->applyRedemption($redemption);
            }

            // STATUS JADI CANCELLED (REFUND)
            if (
                $redemption->isDirty('status') &&
                $redemption->status === 'cancelled' &&
                $redemption->getOriginal('status') === 'sent'
            ) {
                $this->refundRedemption($redemption);
            }

            // PERUBAHAN SETELAH SENT
            if (
                $redemption->status === 'sent' &&
                ($redemption->isDirty('reward_id') || $redemption->isDirty('poin_digunakan'))
            ) {
                $this->updateRedemption($redemption);
            }

        });
    }

    private function refundRedemption(RewardRedemption $redemption)
    {
        $customer = $redemption->customer;
        $reward = $redemption->reward;

        // Balikin poin
        if ($customer) {
            $customer->addPointsWithoutLifetime($redemption->poin_digunakan);

            PointHistori::create([
                'customer_id' => $customer->id,
                'points' => $redemption->poin_digunakan,
                'type' => 'refund',
                'reference_type' => 'redemption',
                'reference_id' => $redemption->id,
                'description' => 'Cancel redemption #' . $redemption->id
            ]);
        }

        // Balikin stok
        if ($reward) {
            $reward->increment('stok');
        }
    }

    // KURANGI POIN & STOK + BUAT POINT HISTORY
    private function applyRedemption(RewardRedemption $redemption)
    {
        $customer = $redemption->customer;
        $reward = $redemption->reward;

        if ($customer) {
            // Kurangi current points
            $customer->reducePoints($redemption->poin_digunakan);

            // Buat point history
            PointHistori::create([
                'customer_id' => $customer->id,
                'points' => -$redemption->poin_digunakan,
                'type' => 'redemption',
                'reference_type' => 'redemption',
                'reference_id' => $redemption->id,
                'description' => 'Redeem reward #' . ($reward->id ?? 'unknown')
            ]);
        }

        if ($reward) {
            $reward->decrement('stok');
        }
    }

    // UPDATE (BALIKIN LAMA → KURANGI BARU) + HISTORY
    private function updateRedemption(RewardRedemption $redemption)
    {
        $customer = $redemption->customer;

        $oldRewardId = $redemption->getOriginal('reward_id');
        $oldPoints = $redemption->getOriginal('poin_digunakan');

        $oldReward = Reward::find($oldRewardId);

        // BALIKIN LAMA
        if ($customer) {
            $customer->addPointsWithoutLifetime($oldPoints);

            // Buat point history untuk pengembalian
            PointHistori::create([
                'customer_id' => $customer->id,
                'points' => $oldPoints,
                'type' => 'refund',
                'reference_type' => 'redemption',
                'reference_id' => $redemption->id,
                'description' => 'Refund points dari reward #' . ($oldReward->id ?? 'unknown')
            ]);
        }

        if ($oldReward) {
            $oldReward->increment('stok');
        }

        $this->applyRedemption($redemption);
    }
}