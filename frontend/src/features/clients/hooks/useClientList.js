import { keepPreviousData, useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useEffect, useState } from 'react'
import { clientApi } from '@/api/client.api'
import { fetchAllClients } from '@/features/clients/utils/fetchAllClients'
import { importClientsFromCsv } from '@/features/clients/utils/importClientsFromCsv'

const PER_PAGE = 20

export function useClientList() {
  const queryClient = useQueryClient()
  const [pendingDeleteClient, setPendingDeleteClient] = useState(null)
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [debouncedSearch, setDebouncedSearch] = useState('')
  const [isExporting, setIsExporting] = useState(false)

  useEffect(() => {
    const timer = setTimeout(() => setDebouncedSearch(search.trim()), 300)
    return () => clearTimeout(timer)
  }, [search])

  const changeSearch = (value) => {
    setSearch(value)
    setPage(1)
  }

  const filters = { text: debouncedSearch || undefined }

  const query = useQuery({
    queryKey: ['clients', { page, per_page: PER_PAGE, ...filters }],
    queryFn: () =>
      clientApi.list({ page, per_page: PER_PAGE, ...filters }).then((res) => res.data.data),
    placeholderData: keepPreviousData,
  })

  const deleteMutation = useMutation({
    mutationFn: (id) => clientApi.delete(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['clients'] })
      setPendingDeleteClient(null)
    },
  })

  const importMutation = useMutation({
    mutationFn: (file) => importClientsFromCsv(file),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['clients'] })
    },
  })

  // Export must cover the whole current filter set, not just the page in memory.
  const fetchAllForExport = async () => {
    setIsExporting(true)
    try {
      return await fetchAllClients(filters)
    } finally {
      setIsExporting(false)
    }
  }

  const pagination = query.data?.pagination ?? null

  return {
    clients: query.data?.clients ?? [],
    pagination,
    page,
    setPage,
    search,
    setSearch: changeSearch,
    isLoading: query.isLoading,
    isFetching: query.isFetching,
    isError: query.isError,
    errorMessage: query.error?.message ?? 'Something went wrong. Please try again.',
    pendingDeleteClient,
    requestDelete: setPendingDeleteClient,
    cancelDelete: () => setPendingDeleteClient(null),
    confirmDelete: () => deleteMutation.mutate(pendingDeleteClient.id),
    isDeleting: deleteMutation.isPending,
    importClients: importMutation.mutate,
    isImporting: importMutation.isPending,
    importResult: importMutation.isSuccess ? importMutation.data : null,
    importErrorMessage: importMutation.isError
      ? (importMutation.error?.message ?? 'Could not import clients.')
      : null,
    resetImport: importMutation.reset,
    fetchAllForExport,
    isExporting,
  }
}
