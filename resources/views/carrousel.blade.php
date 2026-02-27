<div id="myCarousel" class="carousel slide mb-6 border-3 border-bottom border-secondary" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2" class="active"
            aria-current="true"></button>
        <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item home">
            <img src="../image/img5.jpg"
                alt="Imagem ilustrativa de uma vaga especial para pessoas portadoras de deficiência" class="img-fluid">
            <div class="container">
                <div class="carousel-caption text-start">
                    <div
                        class="d-inline-block px-5 pt-2 p-1 bg-dark bg-opacity-50 rounded-5 border border-info border-2">
                        <h2 class="fs-3 sombreado"><strong>Juntos somos mais!</strong></h2>
                        <p class="text-light">Sabe de algum local que está necessitando de <br> elementos que promovam a
                            acessibilidade?</p>
                        <p class="text-light"><a class="btn btn-lg btn-primary rounded-pill"
                                href="{{ route('request') }}">Sugira!</a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item home active">
            <img src="../image/vaga_acessibilidade.jpg" alt="Imagem ilustrativa de um piso tátil" class="img-fluid">
            <div class="container">
                <div class="carousel-caption">
                    <div
                        class="d-inline-block px-5 pt-2 py-1 bg-dark bg-opacity-50 rounded-5 border border-info border-2">
                        <h2 class="fs-3 sombreado"><strong>Bem-vindo(a) ao<br>OuviAcess!</strong></h2>
                        <p class="text-light">Somos um Sistema de Ouvidoria que busca <br> garantir a inclusão de todos!</p>
                        <p class="text-light"><a class="btn btn-lg btn-primary rounded-pill" href="#sobre">Saiba
                                mais</a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="carousel-item home">
            <img src="../image/corrimao.jpg" alt="Imagem ilustrativa de um corrimão junto a uma rampa "
                class="img-fluid">
            <div class="container">
                <div class="carousel-caption text-end">
                    <div
                        class="d-inline-block px-5 pt-2 py-1 bg-dark bg-opacity-50 rounded-5 border border-info border-2">
                        <h2 class="fs-3 sombreado"><strong>Queremos te ouvir!</strong></h2>
                        <p class="text-light">Conhece alguma rampa de acesso, <br> piso tátil, ou
                            corrimão deteriorado?</p>
                        <p class="text-light"><a class="btn btn-lg btn-primary rounded-pill"
                                href="{{ route('request') }}">Denuncie!</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>