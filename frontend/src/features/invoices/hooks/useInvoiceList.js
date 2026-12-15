import { keepPreviousData, useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useEffect, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { invoiceApi } from '@/api/invoice.api'
import { downloadInvoicePdf } from '@/features/invoices/utils/downloadInvoicePdf'
import { fetchAllInvoices } from '@/features/invoices/utils/fetchAllInvoices'
import { invoiceEditPath } from '@/utils/routePaths'

const PER_PAGE = 20

export function useInvoiceList() {
  const queryClient = useQueryClient()
  const navigate = useNavigate()
  const [pendingDeleteInvoice, setPendingDeleteInvoice] = useState(null)
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [debouncedSearch, setDebouncedSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('ALL')
  const [dueFrom, setDueFrom] = useState('')
  const [dueTo, setDueTo] = useState('')
  const [isExporting, setIsExporting] = useState(false)

  useEffect(() => {
    const timer = setTimeout(() => setDebouncedSearch(search.trim()), 300)
    return () => clearTimeout(timer)
  }, [search])

  const changeSearch = (value) => {
    setSearch(value)
    setPage(1)
  }

  const changeStatusFilter = (value) => {
    setStatusFilter(value)
    setPage(1)
  }

  const setDueRange = (from, to) => {
    setDueFrom(from)
    setDueTo(to)
    setPage(1)
  }

  const clearFilters = () => {
    setStatusFilter('ALL')
    setDueFrom('')
    setDueTo('')
    setPage(1)
  }

  const hasActiveFilters = statusFilter !== 'ALL' || Boolean(dueFrom) || Boolean(dueTo)

  const filters = {
    text: debouncedSearch || undefined,
    status: statusFilter !== 'ALL' ? statusFilter : undefined,
    due_from: dueFrom || undefined,
    due_to: dueTo || undefined,
  }

  const query = useQuery({
    queryKey: ['invoices', { page, per_page: PER_PAGE, ...filters }],
    queryFn: () =>
      invoiceApi.list({ page, per_page: PER_PAGE, ...filters }).then((res) => res.data.data),
    placeholderData: keepPreviousData,
  })

  const deleteMutation = useMutation({
    mutationFn: (id) => invoiceApi.delete(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['invoices'] })
      setPendingDeleteInvoice(null)
    },
  })

  const cloneMutation = useMutation({
    mutationFn: (id) => invoiceApi.clone(id),
    onSuccess: (res) => {
      queryClient.invalidateQueries({ queryKey: ['invoices'] })
      navigate(invoiceEditPath(res.data.data.invoice.id))
    },
  })

  const downloadMutation = useMutation({
    mutationFn: (invoice) => downloadInvoicePdf(invoice.id, `${invoice.invoice_number}.pdf`),
  })

  // Export must cover the whole current filter set, not just the page in memory.
  const fetchAllForExport = async () => {
    setIsExporting(true)
    try {
      return await fetchAllInvoices(filters)
    } finally {
      setIsExporting(false)
    }
  }

  return {
    invoices: query.data?.invoices ?? [],
    pagination: query.data?.pagination ?? null,
    page,
    setPage,
    search,
    setSearch: changeSearch,
    statusFilter,
    setStatusFilter: changeStatusFilter,
    dueFrom,
    dueTo,
    setDueRange,
    clearFilters,
    hasActiveFilters,
    isLoading: query.isLoading,
    isFetching: query.isFetching,
    isError: query.isError,
    errorMessage: query.error?.message ?? 'Something went wrong. Please try again.',
    pendingDeleteInvoice,
    requestDelete: setPendingDeleteInvoice,
    cancelDelete: () => setPendingDeleteInvoice(null),
    confirmDelete: () => deleteMutation.mutate(pendingDeleteInvoice.id),
    isDeleting: deleteMutation.isPending,
    cloneInvoice: cloneMutation.mutate,
    cloningInvoiceId: cloneMutation.isPending ? cloneMutation.variables : null,
    downloadInvoice: downloadMutation.mutate,
    downloadingInvoiceId: downloadMutation.isPending ? downloadMutation.variables?.id : null,
    downloadErrorMessage: downloadMutation.isError
      ? (downloadMutation.error?.message ?? 'Could not download the PDF.')
      : null,
    fetchAllForExport,
    isExporting,
  }
}
