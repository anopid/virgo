import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { walletService } from '../services/walletService'
import type { Wallet, AssetBalance, BalanceUpdate } from '../types/wallet.types'

export const useWalletStore = defineStore('wallet', () => {
  // State
  const wallet = ref<Wallet | null>(null)
  const loading = ref(false)

  // Getters
  const usdBalance = computed(() => wallet.value?.usd_balance ?? '0.00000000')
  const assets = computed(() => wallet.value?.assets ?? [])

  const getAsset = computed(() => {
    return (symbol: string): AssetBalance | undefined => {
      return wallet.value?.assets.find((a) => a.symbol === symbol)
    }
  })

  const availableBalance = computed(() => {
    return (symbol: string): string => {
      if (symbol === 'USD') return usdBalance.value
      return getAsset.value(symbol)?.amount ?? '0.00000000'
    }
  })

  // Actions
  async function fetchWallet(): Promise<void> {
    loading.value = true
    try {
      wallet.value = await walletService.getWallet()
    } finally {
      loading.value = false
    }
  }

  function updateFromEvent(update: BalanceUpdate | Wallet): void {
    if (!wallet.value) {
      wallet.value = {
        user_id: (update as Wallet).user_id || 0,
        usd_balance: update.usd_balance,
        assets: Array.isArray(update.assets) ? update.assets : [],
      }
      return
    }

    wallet.value.usd_balance = update.usd_balance

    const assetsArray = Array.isArray(update.assets)
      ? update.assets
      : Object.values(update.assets || {})

    assetsArray.forEach((assetUpdate: AssetBalance) => {
      const existing = wallet.value!.assets.find((a) => a.symbol === assetUpdate.symbol)
      if (existing) {
        existing.amount = assetUpdate.amount
        existing.locked_amount = assetUpdate.locked_amount
      } else {
        wallet.value!.assets.push(assetUpdate)
      }
    })
  }

  return {
    wallet,
    loading,
    usdBalance,
    assets,
    getAsset,
    availableBalance,
    fetchWallet,
    updateFromEvent,
  }
})
