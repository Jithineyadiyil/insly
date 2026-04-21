<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"> Sales Analysis (NEW)</h4>

                <div class="table-responsive">


                    <table class="table color-table primary-table color-bordered-table primary-bordered-table">
                        <thead>
                            <tr>
                                <th>SIZE</th>
                                @foreach (['low' => '1-500,000', 'medium' => '500,001 up to 5M', 'high' => 'Above 5M', 'total' => 'Total'] as $key => $label)
                                <th colspan="3" class="{{ $key }}-size" style='border-right:1px solid #FFF'>{{ $label }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Status</th>
                                @foreach (['low', 'medium', 'high', 'total'] as $key)
                                <th class="{{ $key }}-size">Lost</th>
                                <th class="{{ $key }}-size">WON</th>
                                <th class="{{ $key }}-size" style='border-right:1px solid #FFF'>%</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['count' => 'Q#', 'amount' => 'SAR'] as $dataKey => $rowLabel)
                            <tr>
                                <td>{{ $rowLabel }}</td>
                                @foreach (['low', 'medium', 'high', 'total'] as $key)
                                @php
                                $lost = $firstarray[$key]['data']['lost'][$dataKey];
                                $won = $firstarray[$key]['data']['won'][$dataKey];
                                $total = $won + $lost;
                                $percentage = ($total > 0) ? round(($won / $total) * 100, 2) : 0;
                                @endphp
                                <td>{{ $dataKey === 'amount' ? number_format($lost, 2) : $lost }}</td>
                                <td>{{ $dataKey === 'amount' ? number_format($won, 2) : $won }}</td>
                                <td style='border-right:1px solid #fb9678'>{{ $percentage }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"> </h4>

                <div class="table-responsive">


                    <table class="table color-table primary-table color-bordered-table primary-bordered-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                @foreach (['medical' => 'Medical', 'motor' => 'Motor', 'general' => 'General & Life', 'total' => 'Total'] as $key => $label)
                                <th colspan="3" class="{{ $key }}-size" style='border-right:1px solid #FFF'>{{ $label }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Status</th>
                                @foreach (['medical', 'motor', 'general', 'total'] as $key)
                                <th class="{{ $key }}-size">Lost</th>
                                <th class="{{ $key }}-size">WON</th>
                                <th class="{{ $key }}-size" style='border-right:1px solid #FFF'>%</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['count' => 'Q#', 'amount' => 'SAR'] as $dataKey => $rowLabel)
                            <tr>
                                <td>{{ $rowLabel }}</td>
                                @foreach (['medical', 'motor', 'general', 'total'] as $key)
                                @php
                                $lost = $secondarray[$key]['data']['lost'][$dataKey];
                                $won = $secondarray[$key]['data']['won'][$dataKey];
                                $total = $won + $lost;
                                $percentage = ($total > 0) ? round(($won / $total) * 100, 2) : 0;
                                @endphp
                                <td>{{ $dataKey === 'amount' ? number_format($lost, 2) : $lost }}</td>
                                <td>{{ $dataKey === 'amount' ? number_format($won, 2) : $won }}</td>
                                <td style='border-right:1px solid #fb9678'>{{ $percentage }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"> Renewal Analysis </h4>

                <div class="table-responsive">


                    <table class="table color-table primary-table color-bordered-table primary-bordered-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                @foreach (['new' => 'New', 'renewal' => 'Renewal',  'total' => 'Total'] as $key => $label)
                                <th colspan="3" class="{{ $key }}-size" style='border-right:1px solid #FFF'>{{ $label }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                <th>Status</th>
                                @foreach (['new', 'renewal',  'total'] as $key)
                                <th class="{{ $key }}-size">Lost</th>
                                <th class="{{ $key }}-size">WON</th>
                                <th class="{{ $key }}-size" style='border-right:1px solid #FFF'>%</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['count' => 'Q#', 'amount' => 'SAR'] as $dataKey => $rowLabel)
                            <tr>
                                <td>{{ $rowLabel }}</td>
                                @foreach (['new', 'renewal',  'total'] as $key)
                                @php
                                $lost = $thirdarray[$key]['data']['lost'][$dataKey];
                                $won = $thirdarray[$key]['data']['won'][$dataKey];
                                $total = $won + $lost;
                                $percentage = ($total > 0) ? round(($won / $total) * 100, 2) : 0;
                                @endphp
                                <td>{{ $dataKey === 'amount' ? number_format($lost, 2) : $lost }}</td>
                                <td>{{ $dataKey === 'amount' ? number_format($won, 2) : $won }}</td>
                                <td style='border-right:1px solid #fb9678'>{{ $percentage }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>













