<table>
    <thead>
        <tr>
            <th>NIS</th>
            <th>Nama Siswa</th>
            {{-- Tampilkan header LENGKAP dengan _id --}}
            @foreach($headers as $headerKey)
                <th>{{ $headerKey }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($studentsData as $data)
            <tr>
                <td>{{ $data['student']->nis }}</td>
                <td>{{ $data['student']->full_name }}</td>
                @foreach($headers as $headerKey)
                    @if($data['applicable_headers']->contains($headerKey))
                        {{-- Tampilkan nilai apa adanya (bisa angka, bisa teks dengan tanda khusus) --}}
                        <td>{{ $data['payment_values']->get($headerKey, 0) }}</td>
                    @else
                        <td>TIDAK WAJIB</td>
                    @endif
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>