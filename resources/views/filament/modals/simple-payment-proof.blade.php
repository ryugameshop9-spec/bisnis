<div>
    {{-- Payment Proof Section --}}
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-photo" class="h-5 w-5" />
                Bukti Pembayaran
            </div>
        </x-slot>
        
        @if($record->payment_proof)
            @php
                $fileExtension = pathinfo($record->payment_proof, PATHINFO_EXTENSION);
                $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                $isPdf = strtolower($fileExtension) === 'pdf';
            @endphp
            
            @if($isImage)
                {{-- Image Preview --}}
                <div class="text-center">
                    <img src="{{ route('payment-proof.show', $record->token) }}" 
                         alt="Bukti Pembayaran" 
                         class="max-h-96 w-auto mx-auto rounded-lg shadow-sm">
                    
                    <div class="mt-4">
                        <x-filament::button 
                            tag="a" 
                            :href="route('payment-proof.show', $record->token)" 
                            target="_blank" 
                            icon="heroicon-o-arrow-top-right-on-square"
                            size="sm"
                            outlined>
                            Lihat Ukuran Penuh
                        </x-filament::button>
                    </div>
                </div>
            @elseif($isPdf)
                {{-- PDF Preview --}}
                <div class="text-center">
                    <x-filament::icon icon="heroicon-o-document-text" class="mx-auto h-16 w-16 text-gray-400" />
                    <h4 class="mt-4 font-semibold">File PDF</h4>
                    <p class="mt-2 text-sm text-gray-600">Bukti pembayaran dalam format PDF</p>
                    
                    <div class="mt-4">
                        <x-filament::button 
                            tag="a" 
                            :href="route('payment-proof.show', $record->token)" 
                            target="_blank" 
                            icon="heroicon-o-arrow-down-tray"
                            color="danger"
                            size="sm">
                            Download PDF
                        </x-filament::button>
                    </div>
                </div>
            @else
                {{-- Other File Types --}}
                <div class="text-center">
                    <x-filament::icon icon="heroicon-o-document" class="mx-auto h-16 w-16 text-gray-400" />
                    <h4 class="mt-4 font-semibold">File Bukti Pembayaran</h4>
                    <p class="mt-2 text-sm text-gray-600">Format: {{ strtoupper($fileExtension) }}</p>
                    
                    <div class="mt-4">
                        <x-filament::button 
                            tag="a" 
                            :href="route('payment-proof.show', $record->token)" 
                            target="_blank" 
                            icon="heroicon-o-arrow-down-tray"
                            color="gray"
                            size="sm">
                            Download File
                        </x-filament::button>
                    </div>
                </div>
            @endif
        @else
            {{-- No Payment Proof --}}
            <div class="text-center py-8">
                <x-filament::icon icon="heroicon-o-photo" class="mx-auto h-16 w-16 text-gray-300" />
                <h4 class="mt-4 font-semibold text-gray-500">Tidak Ada Bukti Pembayaran</h4>
                <p class="mt-2 text-sm text-gray-400">Customer belum mengupload bukti pembayaran</p>
            </div>
        @endif
    </x-filament::section>
</div>