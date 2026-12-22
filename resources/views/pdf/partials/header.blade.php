<div class="header">
    <table>
        <tr>
            <td class="logo">
                @if(file_exists(public_path('assets/img/passage4to7-logo.png')))
                    <img src="{{ public_path('assets/img/passage4to7-logo.png') }}" alt="{{ $siteName }}">
                @else
                    {{ $siteName }}
                @endif
            </td>
            <td class="company-info">
                <span class="invoice-label">Invoice</span>
                <strong>{{ $siteName }}</strong><br>
                Email: {{ $email }}<br>
                Phone: {{ $phone }}<br>
                Address: {{ $address }}
            </td>
        </tr>
    </table>
</div>
