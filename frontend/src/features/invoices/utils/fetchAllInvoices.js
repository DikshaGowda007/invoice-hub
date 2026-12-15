import { invoiceApi } from '@/api/invoice.api'

const PER_PAGE = 100

/**
 * The list endpoint is paginated, so anything that needs every matching invoice
 * (the CSV export) has to walk the pages rather than read one.
 */
export async function fetchAllInvoices(filters = {}) {
  const all = []
  let page = 1
  let lastPage = 1

  do {
    const res = await invoiceApi.list({ page, per_page: PER_PAGE, ...filters })
    all.push(...res.data.data.invoices)
    lastPage = res.data.data.pagination.last_page
    page += 1
  } while (page <= lastPage)

  return all
}
