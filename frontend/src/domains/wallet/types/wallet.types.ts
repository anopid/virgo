export interface AssetBalance {
  symbol: string
  amount: string
  locked_amount: string
}

export interface Wallet {
  user_id: number
  usd_balance: string
  assets: AssetBalance[]
}

export interface BalanceUpdate {
  usd_balance: string
  assets: AssetBalance[]
}
