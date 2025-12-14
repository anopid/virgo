export function multiply(a: string, b: string, precision = 8): string {
  const result = parseFloat(a) * parseFloat(b)
  return result.toFixed(precision)
}

export function subtract(a: string, b: string, precision = 8): string {
  const result = parseFloat(a) - parseFloat(b)
  return result.toFixed(precision)
}

export function add(a: string, b: string, precision = 8): string {
  const result = parseFloat(a) + parseFloat(b)
  return result.toFixed(precision)
}

export function compare(a: string, b: string): number {
  const numA = parseFloat(a)
  const numB = parseFloat(b)
  if (numA > numB) return 1
  if (numA < numB) return -1
  return 0
}

export function isPositive(value: string): boolean {
  return parseFloat(value) > 0
}

export function isZero(value: string): boolean {
  return parseFloat(value) === 0
}
