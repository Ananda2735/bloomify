import BankTransferPayment from './components/BankTransferPayment'

function App() {
  return (
    <BankTransferPayment
      totalAmount={76050}
      bankName="SeaBank"
      accountNumber="781 0815 8593 1016"
      dueDateText="18 Desember 2026, 13:25"
      onBack={() => window.history.back()}
      onOpenBankApp={() => alert('Membuka aplikasi SeaBank...')}
    />
  )
}

export default App
