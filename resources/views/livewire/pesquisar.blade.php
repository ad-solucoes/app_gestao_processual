<div>
    <li class="nav-item dropdown">
        <a id="navbarDropdown" class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
            <i class="fa fa-search"></i>
        </a>

        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown" style="width: 760px">
            <div class="px-4 pt-4 pb-2">
                <div class="row">
                    <div class="col-md-4"></div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4"></div>
                </div>
            </div>
        </div>
    </li>
    @push('scripts')
    <script type="text/javascript">
        $(function(){
            $('input[name="tipo"]').on('click', function(){
                var tipo = $(this).val();

                if(tipo == 'solicitacao'){
                    $('.numero_solicitacao').css('display', 'block');
                    $('.numero_processo').css('display', 'none');
                }else{
                    $('.numero_solicitacao').css('display', 'none');
                    $('.numero_processo').css('display', 'block');
                }
            });

            $('#form-pesquisa').on('submit', function(){
                var tipo = $('input[name="tipo"]:checked').val();

                if(tipo == 'solicitacao'){
                    if($('input[name="numero_solicitacao"]').val() == ''){
                        $('#error_numero_solicitacao').html('Número da solicitação é obrigatório.');
                        $('#error_numero_processo').html('');
                        return false;
                    }
                }else{
                    if($('input[name="numero_processo"]').val() == ''){
                        $('#error_numero_solicitacao').html('');
                        $('#error_numero_processo').html('Número do processo é obrigatório.');
                        return false;
                    }
                }

                return true;
            });
        });
    </script>
@endpush
</div>

