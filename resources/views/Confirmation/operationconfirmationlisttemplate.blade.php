                                
                           
                                <table data-toggle="table" data-height="250" data-mobile-responsive="true"  class="table full-color-table full-danger-table hover-table" style="width:75%" id='technicallist'>
                            
                                    <tbody>
                                         @foreach($monthArray as $key =>$month)
                                        <tr id="tr-id-1" class="tr-class-1">
                                            <td id="td-id-1" class="td-class-1"> {{$month}} </td>
                                             <td>
                                                @if ( isset($confirmationEntries[$key]) )
                                                 
                                          <button type="button" class="btn waves-effect waves-light btn-info" style="cursor:none">Confirmed</button>
                                    
                          
                                                @else
                                                  <button type="button" class="btn waves-effect waves-light btn-danger" style="cursor:none">Not Confirm</button>
                                                @endif
                                                 
                                                </td>
                                             <td>
                                   @if( isset($confirmationEntries[$key]) )
                                    
                                    <button type="button" class="btn waves-effect waves-light btn-success dpib_policy_production_confirm" data-year='{{$confirmationEntries[$key]}}' data-month='{{$key}}'>View</button>
                                    
                                    @endif  
                                    
                                </td>
                                            <td>
                                  @if ( isset($filename[$key]) )
                                  
                                  <a href="{{ route('downloadmonthlyproduction',array($key,$confirmationEntries[$key],$filename[$key],2))}}"><button type="button" class="btn waves-effect waves-light btn-warning" >Export</button></a>
                                    @endif    
                                    
                                </td>
                                           
                                            
                                        </tr>
                                       @endforeach
                                       
                                    </tbody>
                                </table>
            