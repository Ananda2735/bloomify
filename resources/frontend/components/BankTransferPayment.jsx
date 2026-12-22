import { useState, useEffect } from 'react';
import './BankTransferPayment.css';

const DEFAULT_STEPS = [
  <>
    Klik <strong>Buka Aplikasi SeaBank</strong> dan log in ke akun SeaBank
  </>,
  <>
    Masuk ke halaman Transfer Virtual Account untuk memeriksa Virtual Account Number{' '}
    <span className="btp-inline-va">781 081585931016</span>
  </>,
  <>
    Pastikan <strong>jumlah</strong> pembayaran sudah benar dan klik{' '}
    <strong>Selanjutnya</strong>
  </>,
  <>
    Periksa semua informasi yang ada di layar sudah benar, kemudian klik{' '}
    <strong>Konfirmasi</strong> dan masukkan <strong>PIN</strong>
  </>,
  <>
    Transaksi akan diproses di aplikasi SeaBank. Setelah transaksi berhasil, klik{' '}
    <strong>Selesai</strong> untuk kembali ke aplikasi
  </>,
];

const MANUAL_STEPS = [
  <>Buka aplikasi SeaBank atau m-Banking bank lain di perangkat Anda</>,
  <>
    Pilih menu <strong>Transfer</strong> lalu pilih <strong>Bank Tujuan: SeaBank</strong>
  </>,
  <>
    Masukkan Nomor Rekening / Virtual Account tujuan dan nominal yang sesuai
  </>,
  <>Periksa detail transaksi, lalu konfirmasi dengan PIN Anda</>,
];

function formatRupiah(amount) {
  return 'Rp' + Number(amount).toLocaleString('id-ID');
}

function formatCountdown(totalSeconds) {
  const hrs = Math.floor(totalSeconds / 3600);
  const mins = Math.floor((totalSeconds % 3600) / 60);
  const secs = totalSeconds % 60;
  return `${hrs} jam ${mins} menit ${secs} detik`;
}

export default function BankTransferPayment({
  totalAmount = 76050,
  bankName = 'SeaBank',
  accountNumber = '781 0815 8593 1016',
  dueDateText = '18 Desember 2026, 13:25',
  initialSeconds = 23 * 3600 + 59 * 60 + 56,
  onBack,
  onOpenBankApp,
}) {
  const [secondsLeft, setSecondsLeft] = useState(initialSeconds);
  const [copied, setCopied] = useState(false);
  const [openSection, setOpenSection] = useState('auto'); // 'auto' | 'manual' | null

  useEffect(() => {
    if (secondsLeft <= 0) return;
    const timer = setInterval(() => {
      setSecondsLeft((prev) => (prev > 0 ? prev - 1 : 0));
    }, 1000);
    return () => clearInterval(timer);
  }, [secondsLeft]);

  const handleCopy = async () => {
    const cleanNumber = accountNumber.replace(/\s+/g, '');
    try {
      await navigator.clipboard.writeText(cleanNumber);
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    } catch {
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    }
  };

  const toggleSection = (section) => {
    setOpenSection((prev) => (prev === section ? null : section));
  };

  return (
    <div className="btp-page">
      <div className="btp-container">
        {/* Header */}
        <header className="btp-header">
          <button
            type="button"
            className="btp-back-btn"
            onClick={onBack}
            aria-label="Kembali"
          >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round">
              <polyline points="15 18 9 12 15 6" />
            </svg>
          </button>
          <h1 className="btp-title">Pembayaran</h1>
        </header>

        {/* Total Pembayaran */}
        <section className="btp-card btp-row-between">
          <span className="btp-label">Total Pembayaran</span>
          <span className="btp-amount">{formatRupiah(totalAmount)}</span>
        </section>

        {/* Bayar Dalam */}
        <section className="btp-card btp-row-between btp-due-row">
          <span className="btp-label">Bayar Dalam</span>
          <div className="btp-due-right">
            <div className="btp-countdown">{formatCountdown(secondsLeft)}</div>
            <div className="btp-due-date">Jatuh tempo {dueDateText}</div>
          </div>
        </section>

        <div className="btp-divider-gap" />

        {/* Bank Info & Rekening */}
        <section className="btp-card btp-bank-section">
          <div className="btp-bank-header">
            <div className="btp-bank-logo" aria-hidden="true">
              <span>S</span>
            </div>
            <span className="btp-bank-name">{bankName}</span>
          </div>

          <div className="btp-va-box">
            <div className="btp-va-label">No. Rekening</div>
            <div className="btp-va-row">
              <span className="btp-va-number">{accountNumber}</span>
              <button
                type="button"
                className="btp-copy-btn"
                onClick={handleCopy}
              >
                {copied ? 'Tersalin' : 'Salin'}
              </button>
            </div>
          </div>

          <div className="btp-verify-note">
            Proses verifikasi kurang dari 10 menit setelah pembayaran berhasil
          </div>
          <p className="btp-bank-note">
            Menerima transfer dari semua bank. Pastikan memilih {bankName} sebagai bank tujuan.
          </p>
        </section>

        <div className="btp-divider-gap" />

        {/* Accordion: Transfer Bank */}
        <section className="btp-card btp-accordion">
          <button
            type="button"
            className="btp-accordion-trigger"
            onClick={() => toggleSection('auto')}
            aria-expanded={openSection === 'auto'}
          >
            <span>Transfer Bank</span>
            <svg
              className={`btp-chevron ${openSection === 'auto' ? 'is-open' : ''}`}
              width="18"
              height="18"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
            >
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </button>

          {openSection === 'auto' && (
            <ol className="btp-steps">
              {DEFAULT_STEPS.map((step, idx) => (
                <li key={idx} className="btp-step-item">
                  <span className="btp-step-num">{idx + 1}</span>
                  <div className="btp-step-text">{step}</div>
                </li>
              ))}
            </ol>
          )}
        </section>

        {/* Accordion: Transfer Bank (Manual) */}
        <section className="btp-card btp-accordion btp-accordion-border-top">
          <button
            type="button"
            className="btp-accordion-trigger"
            onClick={() => toggleSection('manual')}
            aria-expanded={openSection === 'manual'}
          >
            <span>Transfer Bank (Buka App {bankName} Secara Manual)</span>
            <svg
              className={`btp-chevron ${openSection === 'manual' ? 'is-open' : ''}`}
              width="18"
              height="18"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
            >
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </button>

          {openSection === 'manual' && (
            <ol className="btp-steps">
              {MANUAL_STEPS.map((step, idx) => (
                <li key={idx} className="btp-step-item">
                  <span className="btp-step-num">{idx + 1}</span>
                  <div className="btp-step-text">{step}</div>
                </li>
              ))}
            </ol>
          )}
        </section>

        {/* Bottom CTA */}
        <footer className="btp-footer">
          <button
            type="button"
            className="btp-cta-btn"
            onClick={onOpenBankApp}
          >
            Buka Aplikasi {bankName}
          </button>
        </footer>
      </div>
    </div>
  );
}
