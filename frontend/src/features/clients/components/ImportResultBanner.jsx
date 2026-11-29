import { AlertTriangle, CheckCircle2, ChevronDown, ChevronUp, Download, X } from 'lucide-react'
import { useMemo, useState } from 'react'
import { cn } from 'cn'
import { Button } from '@/components/ui/button'
import { Card, CardContent } from '@/components/ui/card'
import { downloadImportErrorsCsv, groupImportErrorsByReason } from '@/utils/importErrors'

export function ImportResultBanner({ result, onDismiss }) {
  const [showErrors, setShowErrors] = useState(false)
  const groupedErrors = useMemo(() => groupImportErrorsByReason(result.errors), [result.errors])

  const hasErrors = result.errorCount > 0

  return (
    <Card
      className={cn(
        'mb-4 overflow-hidden border-l-4 p-0 ring-1',
        hasErrors
          ? 'border-l-warning bg-warning-bg ring-warning/25'
          : 'border-l-success bg-success-bg ring-success/25',
      )}
    >
      <CardContent className="flex items-start gap-3 py-3.5">
        <div
          className={cn(
            'flex h-8 w-8 shrink-0 items-center justify-center rounded-full',
            hasErrors ? 'bg-warning/15 text-warning' : 'bg-success/15 text-success',
          )}
        >
          {hasErrors ? <AlertTriangle size={16} /> : <CheckCircle2 size={16} />}
        </div>
        <div className="min-w-0 flex-1">
          <p className={cn('text-sm font-semibold', hasErrors ? 'text-warning' : 'text-success')}>
            Imported {result.successCount} of {result.totalRows} client
            {result.totalRows === 1 ? '' : 's'}.
            {hasErrors && ` ${result.errorCount} skipped.`}
          </p>
          {result.errors.length > 0 && (
            <div className="mt-2 flex items-center gap-4">
              <button
                type="button"
                onClick={() => setShowErrors((shown) => !shown)}
                className="flex items-center gap-1 text-xs font-semibold text-warning hover:underline"
              >
                {showErrors ? <ChevronUp size={13} /> : <ChevronDown size={13} />}
                {showErrors ? 'Hide details' : 'View details'}
              </button>
              <button
                type="button"
                onClick={() => downloadImportErrorsCsv(result.errors)}
                className="flex items-center gap-1 text-xs font-semibold text-warning hover:underline"
              >
                <Download size={13} />
                Download error report
              </button>
            </div>
          )}
        </div>
        <Button variant="ghost" size="icon-sm" aria-label="Dismiss" onClick={onDismiss}>
          <X size={14} />
        </Button>
      </CardContent>
      {showErrors && result.errors.length > 0 && (
        <div className="divide-y divide-danger/15 border-t border-danger/20 bg-danger-bg">
          {groupedErrors.map((group) => (
            <div key={group.reason} className="flex items-center gap-2.5 px-4 py-2.5 text-xs">
              <span className="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-danger/15 px-1 text-[11px] font-bold text-danger">
                {group.count}
              </span>
              <span className="font-medium text-danger">{group.reason}</span>
              <span className="ml-auto shrink-0 text-danger/70">
                row{group.count === 1 ? '' : 's'} {group.rangeLabel}
              </span>
            </div>
          ))}
        </div>
      )}
    </Card>
  )
}
