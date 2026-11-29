import { AlertTriangle, X } from 'lucide-react'
import { Button } from '@/components/ui/button'
import { Card, CardContent } from '@/components/ui/card'

export function ImportErrorBanner({ message, onDismiss }) {
  return (
    <Card className="mb-4 overflow-hidden border-l-4 border-l-danger bg-danger-bg p-0 ring-1 ring-danger/25">
      <CardContent className="flex items-center gap-3 py-3.5">
        <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-danger/15 text-danger">
          <AlertTriangle size={16} />
        </div>
        <p className="flex-1 text-sm font-semibold text-danger">{message}</p>
        <Button variant="ghost" size="icon-sm" aria-label="Dismiss" onClick={onDismiss}>
          <X size={14} />
        </Button>
      </CardContent>
    </Card>
  )
}
