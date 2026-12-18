# Лаванда – веб продавница (WooCommerce + plugin)

Функционално решение за **Трета домашна работа: Имплементација** по предметот
*Анализа и дизајн на информациски системи* (ФИНКИ, 2026/2027).
Автор: Драги Постоловски (269066).

Бизнис случај: мала занаетчиска продавница за природна козметика „Лаванда“ ја заменува продажбата
преку Instagram/Facebook директни пораки со веб продавница со достава, дополнителна продажба и миграција на податоци.

## ▶ Пробај го решението (без инсталација)

**[Отвори ја продавницата во WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/dragipostolovski/lavanda-webshop/master/blueprint.json)**

Playground е официјалниот WordPress што работи во прелистувачот. Blueprint-от ([`blueprint.json`](blueprint.json))
ги инсталира WooCommerce, темата Storefront и plugin-от од ова repo, и генерира демо продавница
(12 производи, 25 купувачи, ~200 нарачки за 6 месеци, пратки во различни состојби).
Првото вчитување трае неколку минути (се инсталираат WooCommerce и демо податоците). Најавени сте како администраторката **Ана Петровска**,
која има 6 претходни нарачки, па во кошничката добива попуст за лојалност.

Што да пробате:

1. Отворете **Сапун со лаванда** → блок „Често купувано заедно“.
2. Додајте го во кошничката → лента „Уште X ден. до бесплатна достава“, препораки „Често купувано заедно“ и „До бесплатна достава“, попуст за лојалност 10 %.
3. Додајте препорака („+ Додај“) → ставката е означена како *Препорака* (`is_upsell`).
4. **Наплата** → плаќање при достава (откуп) или платежна картичка (демо, без внес на податоци).
5. По нарачката: **Моја сметка → Нарачки → Види** → „Следи пратка“.
6. Админ: **WooCommerce → Нарачки → нарачка** → кутијата „Пратка (Лаванда)“ ги прикажува дозволените премини од дијаграмот на состојби.
7. Админ: **Лаванда → Извештаи** и **Лаванда → Правила за препорака**.

## Екрани (мокапи од ДЗ3)

| Кошничка и препораки | Наплата |
|---|---|
| ![Кошничка](docs/mockups/kosnicka-preporaki.png) | ![Наплата](docs/mockups/naplata.png) |
| **Достава (следење и управител)** | **Извештаи** |
| ![Достава](docs/mockups/dostava.png) | ![Извештаи](docs/mockups/izvestai.png) |

## Што прави plugin-от (`lavanda-shop/`)

| Дел од ДЗ1/ДЗ2 | Имплементација |
|---|---|
| Процес 6.1 Пресметај асоцијативни правила (D3 → D6) | `Lavanda_Recommendation_Engine::compute_rules()` – Apriori за парови (поддршка ≥ 2 %, доверба ≥ 15 %, lift), WP-Cron секој ден и копче во админ; табела `wp_lavanda_association_rule` |
| Процес 6.2 „Често купувано заедно“ | `Lavanda_Strategy_Frequently_Bought_Together` (шаблон Strategy) – страница за производ и кошничка |
| Процес 6.3 Износ до бесплатна достава | `Lavanda_Strategy_Free_Shipping_Threshold` и лентата „Уште X ден.“ |
| Табела на одлуки (У1 ≥ 1.500 ден., У2 ≥ 5 нарачки) | зона за достава „Македонија“ (150 ден. / бесплатно од 1.500 ден., износ пред попуст) + `Lavanda_Cart_Rules` (попуст за лојалност 10 %) |
| OrderItem.isUpsell, rec_strategy | мета-податоци `_lavanda_is_upsell`, `_lavanda_rec_strategy` на ставката (мерење на Ц1) |
| Процес 4 Плаќање (CardPayment / CashOnDelivery) | WooCommerce откуп + `Lavanda_Gateway_Card_Demo` (симулиран cPay) |
| Процес 5 Достава, UML дијаграм на состојби | `Lavanda_Shipment` – Created → PickedUp → InTransit → OutForDelivery → Delivered / FailedAttempt (≤ 2 обиди) → Returned, Cancelled; webhook `POST /wp-json/lavanda/v1/courier-webhook` (CourierService адаптер) |
| Процес 7 Миграција (Ц3) | мигрираните нарачки се означени со `_lavanda_migrated`, купувачите со `lavanda_source=instagram` |
| Извештаи (ДЗ3, т. 2) | `Lavanda_Reports` – месечна ПВН и удел на дополнителна продажба, ефект по стратегија, правила, пратки по статус, исклучоци, миграција; CSV извоз |

## Структура

```
blueprint.json                     – WordPress Playground (WooCommerce + Storefront + plugin + демо)
lavanda-shop/
  lavanda-shop.php                 – вклучување, константи на бизнис правилата
  includes/class-rules-store.php   – D6 табела association_rule
  includes/class-recommendation-strategies.php
  includes/class-recommendation-engine.php
  includes/class-storefront.php    – приказ на препораките, ознака is_upsell
  includes/class-cart-rules.php    – попуст за лојалност, бесплатна достава
  includes/class-shipment.php      – состојби на пратката, админ, webhook, следење
  includes/class-reports.php       – извештаи
  includes/class-gateway-card-demo.php
  includes/class-mk-strings.php    – македонски текстови за WooCommerce/Storefront
  includes/demo-data.php           – демо податоци
  assets/                          – CSS и илустрации на производите
```

## Локално

Потребни се WordPress 6.5+, PHP 7.4+ и WooCommerce. Копирајте ја папката `lavanda-shop` во
`wp-content/plugins/` и активирајте го plugin-от. Демо податоците се генерираат со
`wp eval 'lavanda_seed_demo();'` (само на празна инсталација).

Или со Playground CLI:

```
npx @wp-playground/cli server --blueprint=blueprint.json --login
```

## Забелешки

- Податоците (купувачи, нарачки) се измислени и служат само за демонстрација.
- Плаќањето со картичка е симулирано; не се внесуваат и не се чуваат податоци за картичка.
- Нарачките се чуваат во WooCommerce (HPOS); plugin-от користи само `WC_Order` API.
