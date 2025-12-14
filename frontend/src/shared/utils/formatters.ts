export function formatPrice(value: string | number, decimals = 2): string {
  return parseFloat(String(value)).toLocaleString('en-US', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  })
}

export function formatCrypto(value: string | number, decimals = 8): string {
  return parseFloat(String(value)).toFixed(decimals)
}

export function formatUSD(value: string | number): string {
  return `$${formatPrice(value)}`
}

export function formatPercent(value: number): string {
  return `${(value * 100).toFixed(2)}%`
}

export function formatDate(date: string | Date): string {
  return new Date(date).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
