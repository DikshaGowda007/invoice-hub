import {
  ChevronLeftIcon,
  ChevronRightIcon,
  ChevronsLeftIcon,
  ChevronsRightIcon,
} from "lucide-react"
import { Button } from "@/components/ui/button"
import { cn } from "cn"

const CELL = "size-7 rounded-lg tabular-nums active:translate-y-0"
const QUIET = "text-muted-foreground hover:bg-secondary hover:text-foreground"
const WINDOW = 5

function pageItemsFor(currentPage, lastPage) {
  if (lastPage <= 7) {
    return Array.from({ length: lastPage }, (_, i) => i + 1)
  }

  const start = Math.max(1, Math.min(currentPage - Math.floor(WINDOW / 2), lastPage - WINDOW + 1))
  const end = Math.min(lastPage, start + WINDOW - 1)

  const items = []
  if (start > 1) items.push("start-ellipsis")
  for (let page = start; page <= end; page += 1) items.push(page)
  if (end < lastPage) items.push("end-ellipsis")

  return items
}

function Pagination({ className, pagination, onPageChange, ...props }) {
  if (!pagination) return null

  const { current_page: currentPage, last_page: lastPage, from, to, total } = pagination

  if (total === 0) return null

  const atStart = currentPage <= 1
  const atEnd = currentPage >= lastPage

  return (
    <div
      data-slot="pagination"
      className={cn(
        "flex flex-wrap items-center justify-between gap-3 border-t border-border px-4 py-3",
        className
      )}
      {...props}
    >
      <p className="text-sm text-muted-foreground tabular-nums">
        Showing <span className="font-medium text-foreground">{from.toLocaleString()}</span>–
        <span className="font-medium text-foreground">{to.toLocaleString()}</span> of{" "}
        <span className="font-medium text-foreground">{total.toLocaleString()}</span>
      </p>

      {lastPage > 1 && (
        <nav
          aria-label="Pagination"
          className="inline-flex items-center gap-0.5 rounded-xl border border-border/60 bg-card p-1 shadow-sm"
        >
          <Button
            variant="ghost"
            size="icon"
            className={cn(CELL, QUIET)}
            aria-label="First page"
            disabled={atStart}
            onClick={() => onPageChange(1)}
          >
            <ChevronsLeftIcon />
          </Button>

          <Button
            variant="ghost"
            size="icon"
            className={cn(CELL, QUIET)}
            aria-label="Previous page"
            disabled={atStart}
            onClick={() => onPageChange(currentPage - 1)}
          >
            <ChevronLeftIcon />
          </Button>

          {pageItemsFor(currentPage, lastPage).map((item) =>
            typeof item === "number" ? (
              <Button
                key={item}
                variant={item === currentPage ? "default" : "ghost"}
                size="icon"
                className={cn(CELL, item === currentPage ? "shadow-sm" : QUIET)}
                aria-label={`Page ${item}`}
                aria-current={item === currentPage ? "page" : undefined}
                onClick={() => onPageChange(item)}
              >
                {item}
              </Button>
            ) : (
              <span
                key={item}
                aria-hidden="true"
                className="flex size-7 select-none items-center justify-center text-sm text-muted-foreground"
              >
                …
              </span>
            )
          )}

          <Button
            variant="ghost"
            size="icon"
            className={cn(CELL, QUIET)}
            aria-label="Next page"
            disabled={atEnd}
            onClick={() => onPageChange(currentPage + 1)}
          >
            <ChevronRightIcon />
          </Button>

          <Button
            variant="ghost"
            size="icon"
            className={cn(CELL, QUIET)}
            aria-label="Last page"
            disabled={atEnd}
            onClick={() => onPageChange(lastPage)}
          >
            <ChevronsRightIcon />
          </Button>
        </nav>
      )}
    </div>
  )
}

export { Pagination }
