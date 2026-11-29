import { downloadCsv, todayStamp } from '@/utils/csvExport'

function formatRowRanges(rows) {
  const sorted = [...rows].sort((a, b) => a - b)
  const ranges = []
  let start = sorted[0]
  let end = sorted[0]

  for (let i = 1; i < sorted.length; i += 1) {
    if (sorted[i] === end + 1) {
      end = sorted[i]
    } else {
      ranges.push(start === end ? `${start}` : `${start}–${end}`)
      start = sorted[i]
      end = sorted[i]
    }
  }
  ranges.push(start === end ? `${start}` : `${start}–${end}`)

  return ranges.join(', ')
}

function capitalize(text) {
  return text.charAt(0).toUpperCase() + text.slice(1)
}

/**
 * @param {{row: number, reason: string}[]} errors
 * @returns {{reason: string, rows: number[], count: number, rangeLabel: string}[]}
 */
export function groupImportErrorsByReason(errors) {
  const groups = new Map()

  for (const { row, reason } of errors) {
    if (!groups.has(reason)) groups.set(reason, [])
    groups.get(reason).push(row)
  }

  return [...groups.entries()]
    .map(([reason, rows]) => ({ reason, rows, count: rows.length, rangeLabel: formatRowRanges(rows) }))
    .sort((a, b) => b.count - a.count)
}

export function downloadImportErrorsCsv(errors, filename = `import-errors-${todayStamp()}.csv`) {
  const columns = [
    { header: 'Row', value: (error) => error.row },
    { header: 'Reason', value: (error) => capitalize(error.reason) },
  ]
  downloadCsv(filename, columns, errors)
}
