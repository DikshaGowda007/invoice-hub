import { clientApi } from '@/api/client.api'

const MAX_ATTEMPTS = 30
const POLL_INTERVAL_MS = 800

export async function importClientsFromCsv(file) {
  const dispatchRes = await clientApi.import(file)
  const importId = dispatchRes.data.data.import_id

  for (let attempt = 0; attempt < MAX_ATTEMPTS; attempt += 1) {
    await new Promise((resolve) => setTimeout(resolve, POLL_INTERVAL_MS))

    const statusRes = await clientApi.importStatus(importId)
    const clientImport = statusRes.data.data.import

    if (clientImport.status === 'COMPLETED') {
      return {
        totalRows: clientImport.total_rows,
        successCount: clientImport.success_count,
        errorCount: clientImport.error_count,
        errors: clientImport.errors ?? [],
      }
    }
    if (clientImport.status === 'FAILED') {
      throw new Error('Import failed. Please check the file and try again.')
    }
  }

  throw new Error('Import is taking longer than expected. Please check back shortly.')
}
