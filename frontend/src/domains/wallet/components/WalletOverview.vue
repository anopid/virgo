<script setup lang="ts">
  import { onMounted } from 'vue'
  import { useWalletStore } from '../stores/walletStore'
  import AppCard from '@/shared/components/ui/AppCard.vue'
  import AppSpinner from '@/shared/components/ui/AppSpinner.vue'
  import { formatUSD, formatCrypto } from '@/shared/utils/formatters'
  import { add } from '@/shared/utils/decimal'

  const walletStore = useWalletStore()

  onMounted(async () => {
    if (!walletStore.wallet) {
      await walletStore.fetchWallet()
    }
  })

  function getTotalAssetAmount(amount: string, lockedAmount: string): string {
    return formatCrypto(add(amount, lockedAmount), 8)
  }
</script>

<template>
  <AppCard title="Wallet">
    <div v-if="walletStore.loading" class="flex justify-center py-4">
      <AppSpinner />
    </div>

    <div v-else class="space-y-4">
      <div class="p-4 bg-gray-50 rounded-lg">
        <p class="text-sm text-gray-500">USD Balance</p>
        <p class="text-2xl font-bold text-gray-900">
          {{ formatUSD(walletStore.usdBalance) }}
        </p>
      </div>

      <div class="space-y-2">
        <h4 class="text-sm font-medium text-gray-700">Assets</h4>

        <div
          v-for="asset in walletStore.assets"
          :key="asset.symbol"
          class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"
        >
          <div>
            <p class="font-medium text-gray-900">{{ asset.symbol }}</p>
            <p class="text-xs text-gray-500">
              Available: {{ formatCrypto(asset.amount) }} | Locked:
              {{ formatCrypto(asset.locked_amount) }}
            </p>
          </div>
          <p class="text-lg font-semibold text-gray-900">
            {{ getTotalAssetAmount(asset.amount, asset.locked_amount) }}
          </p>
        </div>

        <p v-if="walletStore.assets.length === 0" class="text-sm text-gray-500 text-center py-2">
          No assets yet
        </p>
      </div>
    </div>
  </AppCard>
</template>
