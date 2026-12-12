<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Электровелик';
?>
<div class="site-index">

    <div class="hero">

        <div class="container">
            <h1>Насладитесь природой</h1>
            <span>Арендуйте электровелосипед и отправляйтесь туда, где слышно лес, а подъёмы становятся частью удовольствия.</span>

            <div class="btns">
                <?= Html::a('Выбрать велосипед', ['bikes'], ['class' => 'btn btn-orange pulse-button']) ?>
                <!-- <button type="button" class="btn btn-secondary">Посмотреть маршруты</button> -->
            </div>
        </div>

    </div>

    <div class="body-content">

        <div class="cards">

            <h2>Наши преимущества</h2>

            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">До 80 км без подзарядки</h5>
                            <p class="card-text">Заряда хватит на неспешный день в лесу и дорогу обратно.</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Всё готово к поездке</h5>
                            <p class="card-text">Настроим велосипед, выдадим шлем, замок и набор первой помощи.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Маршруты без сюрпризов</h5>
                            <p class="card-text">Поделимся GPX-треком и подскажем лучшие места для остановки.</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Бережно к тропам</h5>
                            <p class="card-text">Часть аренды направляем на уборку и поддержку маршрутов.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="trails">

            <h2>Популярные маршруты</h2>

            <div class="row">
                <div class="card" style="width: 21rem;">
                    <img class="card-img-top" src="<?= Url::to('@web/images/hero.png') ?>" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Сосновый берег</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <a href="#" class="btn btn-orange">Подробнее</a>
                    </div>
                </div>
                <div class="card" style="width: 21rem;">
                    <img class="card-img-top" src="<?= Url::to('@web/images/hero.png') ?>" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Озёрное кольцо</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <a href="#" class="btn btn-orange">Подробнее</a>
                    </div>
                </div>
                <div class="card" style="width: 21rem;">
                    <img class="card-img-top" src="<?= Url::to('@web/images/hero.png') ?>" alt="Card image cap">
                    <div class="card-body">
                        <h5 class="card-title">Тропа старых елей</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <a href="#" class="btn btn-orange">Подробнее</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="call-to-action">
            <div class="text">
                <h2>Оставьте заявку</h2>
                <small>И мы поможем вам подобрать велосипед и маршрут</small>
            </div>
            <form>
                <div class="form-group">
                    <label for="exampleInputEmail1">Адрес почты</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Имя</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                </div>
                <button type="submit" class="btn btn-orange">Отправить заявку</button>
            </form>

        </div>

    </div>
</div>