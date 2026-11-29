import { Loader2, Upload } from 'lucide-react'
import { useRef } from 'react'
import { Button } from '@/components/ui/button'

export function ImportCsvButton({ onFileSelected, isImporting }) {
  const inputRef = useRef(null)

  const handleChange = (e) => {
    const file = e.target.files?.[0]
    e.target.value = ''
    if (file) onFileSelected(file)
  }

  return (
    <>
      <input
        ref={inputRef}
        type="file"
        accept=".csv,text/csv"
        className="hidden"
        onChange={handleChange}
      />
      <Button variant="secondary" disabled={isImporting} onClick={() => inputRef.current?.click()}>
        {isImporting ? (
          <Loader2 data-icon="inline-start" size={14} className="animate-spin" />
        ) : (
          <Upload data-icon="inline-start" size={14} />
        )}
        {isImporting ? 'Importing...' : 'Import CSV'}
      </Button>
    </>
  )
}
