import { clientApi } from '@/api/client.api'

const PER_PAGE = 100

/**
 * The list endpoint is paginated, so anything that needs every matching client
 * (a CSV export, a client picker) has to walk the pages rather than read one.
 */
export async function fetchAllClients(filters = {}) {
  const all = []
  let page = 1
  let lastPage = 1

  do {
    const res = await clientApi.list({ page, per_page: PER_PAGE, ...filters })
    all.push(...res.data.data.clients)
    lastPage = res.data.data.pagination.last_page
    page += 1
  } while (page <= lastPage)

  return all
}
