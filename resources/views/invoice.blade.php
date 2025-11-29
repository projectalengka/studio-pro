<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $record->id }}</title>
    <style>
        /* RESET DASAR */
        @page { margin: 0px; }
        body { margin: 0px; font-family: sans-serif; font-size: 14px; color: #333; }

        /* CONTAINER UTAMA (Agar tidak mepet pinggir kertas) */
        .container { padding: 40px; }

        /* HEADER */
        .header-bg { background-color: #f8f9fa; padding: 40px; border-bottom: 2px solid #eee; }
        .logo { font-size: 26px; font-weight: bold; color: #2563eb; text-transform: uppercase; }
        .company-name { font-weight: bold; font-size: 16px; margin-bottom: 5px; }
        .company-info { font-size: 13px; color: #666; line-height: 1.4; }

        /* TABEL UTAMA (Untuk Layout 2 Kolom) */
        .layout-table { width: 100%; border-collapse: collapse; }
        .layout-table td { vertical-align: top; }

        /* INFO CLIENT & INVOICE */
        .invoice-title { font-size: 24px; font-weight: bold; color: #ccc; text-align: right; margin: 0; }
        .invoice-number { font-size: 14px; font-weight: bold; text-align: right; margin: 5px 0; }
        .invoice-date { font-size: 12px; color: #777; text-align: right; }
        
        .client-label { font-size: 10px; color: #aaa; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .client-name { font-size: 18px; font-weight: bold; margin: 5px 0; color: #222; }
        .client-phone { font-size: 13px; color: #666; }

        /* TABEL ITEM (Striped) */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .items-table th { background-color: #2563eb; color: white; padding: 12px; text-align: left; font-size: 11px; text-transform: uppercase; }
        .items-table td { padding: 15px 12px; border-bottom: 1px solid #eee; }
        .items-table tr:nth-child(even) { background-color: #f9f9f9; }

        /* TOTAL SECTION (Memakai Tabel agar tidak berantakan) */
        .total-table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .total-label { text-align: right; padding: 10px; font-weight: bold; color: #555; }
        .total-value { text-align: right; padding: 10px; font-size: 18px; font-weight: bold; color: #2563eb; width: 150px; }
        
        /* BADGE STATUS */
        .badge-paid { background-color: #10b981; color: white; padding: 5px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; display: inline-block; }
        .badge-unpaid { background-color: #ef4444; color: white; padding: 5px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; display: inline-block; }

        /* FOOTER */
        .footer { position: fixed; bottom: 0; left: 0; right: 0; padding: 30px 40px; background-color: #f8f9fa; text-align: center; font-size: 11px; color: #999; border-top: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="header-bg">
        <table class="layout-table">
            <tr>
                <td width="50%">
                    <div class="logo">ALENGKA PROJECT</div>
                </td>
                <td width="50%" align="right">
                    <div class="company-name">Alengka Project Studio</div>
                    <div class="company-info">
                        Jalan Kreatif No. 12, Surabaya<br>
                        halo@studiopro.com<br>
                        +62 877 5322 2386
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="container">
        
        <table class="layout-table">
            <tr>
                <td width="60%">
                    <div class="client-label">Tagihan Kepada:</div>
                    <div class="client-name">{{ $record->client_name }}</div>
                    <div class="client-phone">
                        {{ $record->client_phone ? '+62 ' . preg_replace('/^0/', '', $record->client_phone) : '-' }}
                    </div>
                </td>
                <td width="40%" align="right">
                    <div class="invoice-title">INVOICE</div>
                    <div class="invoice-number">#INV-{{ str_pad($record->id, 5, '0', STR_PAD_LEFT) }}</div>
                    <div class="invoice-date">Tanggal: {{ date('d F Y', strtotime($record->created_at)) }}</div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th width="50%">Deskripsi Pekerjaan</th>
                    <th width="20%">Kategori</th>
                    <th width="30%" align="right">Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $record->title }}</strong><br>
                        <span style="color: #888; font-size: 12px;">Jasa desain profesional sesuai brief.</span>
                    </td>
                    <td>{{ $record->category }}</td>
                    <td align="right">Rp {{ number_format($record->price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="total-table">
            <tr>
                <td width="60%"></td> 
                
                <td width="40%" align="right">
                    <table width="100%">
                        <tr>
                            <td class="total-label">Total Tagihan:</td>
                            <td class="total-value">Rp {{ number_format($record->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" align="right" style="padding-top: 10px;">
                                @if($record->status == 'done')
                                    <span class="badge-paid">LUNAS / PAID</span>
                                @else
                                    <span class="badge-unpaid">BELUM LUNAS</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

    </div>

    <div class="footer">
        Terima kasih atas kepercayaan Anda.<br>
        Silakan transfer pembayaran ke <strong>BCA 1234567890 a.n Alengka Project</strong>
    </div>

</body>
</html>