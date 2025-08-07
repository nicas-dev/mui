<div class="navview-content">
    <main id="page-content">
        <style>
            .navview-content {
                background: url("{{ asset('images/medical.jpg') }}") bottom right no-repeat;
                background-size: cover;
            }
            
            .dark-side {
                .navview-content {
                    background: url("/images/bg-2.jpg") bottom right no-repeat;
                }
            }
        </style>

        <div class="content h-100">
    <div class="container-xl h-100-vh">
    <div class="h-100 d-flex flex-center">
        <div class="row w-100 flex-justify-content-center m-0">
            <div class="cell sm-10 offset-sm-1 cell-md-6 d-flex flex-center"> 
                <div class="box shadow-large-extra bg-glassmorphism fg-white bd-white">
                    <div class="h3 text-weight-7 border-bottom bd-white pb-2">Ingresar al Sistema</div>
                    <div>
                        Bienvenido a nuesto sistema! 
                    </div>
                    <div>
                        Ingrese sus credenciales para continuar.
                    </div>

                    <form action="http://localhost/scm/public/" class="mt-4 mb-2">
                        <div class="form-group">
                            <input type="text" data-role="input" data-label="Usuario" placeholder="Escriba su usuario" data-prepend="<span class='mif-person'>"/>
                        </div>
                        <div class="form-group">
                            <input type="password" data-role="input" data-label="Contraseña" placeholder="Escriba su contraseña..." data-prepend="<span class='mif-lock'>"/>
                        </div>
                        <div class="form-group" style="--checkbox-color: #fff">
                            <label class=" d-flex flex-row gap-2">
                                <input type="checkbox" data-role="checkbox" />
                                Recuerdame
                            </label>
                        </div>
                        <div class="form-actions border-top border-bottom bd-white pt-6 pb-6 d-flex flex-justify-start flex-align-center z-1">
                            <button id="boton" class="button primary onclick="go">Ingresar</button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>    
</div>

    </main>
</div>