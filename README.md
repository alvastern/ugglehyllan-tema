# Ugglehyllan – WordPress-tema

I denna laboration har jag som student fått möjligheten att skapa ett wordpress-tema baserat på min tidigare statiska webbplats. Wordpress-temat illustrerar en fiktiv bokhandel som heter Ugglehyllan som säljer Harry Potter-böcker.

**Publicerad webbplats:** [Ugglehyllan på Mittuniversitetets studentserver](https://studenter.miun.se/~alst2511/writeable/wordpress/)

## Webbplatsens sidor

- **Hem** - visar en introduktion, en presentation av bokhandeln och personalen samt de två senaste nyheterna med utvalda bilder, utdrag och Läs mer-länkar.
- **Böcker** - visar de sex böckerna i sortimentet med omslag, beskrivningar och länkar till beställningsformuläret.
- **Nyheter** - visar publicerade nyheter med fullständig text, utvalda bilder och länkar till Beställ.
- **Beställ böcker** - innehåller ett beställningsformulär där besökaren kan ange antal exemplar för flera titlar.
- **AI-användning** - beskriver hur ChatGPT användes som stöd och vilka slutsatser jag drog.

## Tillägg

| Tillägg | Användning |
| --- | --- |
| [Formidable Forms](https://wordpress.org/plugins/formidable/) | Skapar beställningsformuläret och sparar inskickade beställningsförfrågningar i WordPress |
| [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/) | Hanterar SEO-titel och metabeskrivning, med startsidan som konfigurerat exempel |
| [Statify](https://wordpress.org/plugins/statify/) | Registrerar sidvisningar och visar statistik i WordPress kontrollpanel |

## Installation och konfiguration

1. Lägg temamappen i `wp-content/themes/` och aktivera **Ugglehyllan** under **Utseende → Teman**.
2. Skapa sidorna i WordPress. Välj **Hem** som statisk startsida och **Nyheter** som inläggssida under **Inställningar → Läsning**.
3. Tilldela mallen **Bred sida** till Böcker och **Smal sida** till Beställ böcker. Använd sidans slug `bestall` för att temats beställningslänkar ska fungera.
4. Tilldela menyn platsen **Huvudmeny** och lägg till blocket **Senaste inläggen** i widgetytan **Sidfot**.
5. Installera och aktivera tilläggen. Skapa beställningsformuläret i Formidable Forms och lägg in det på **Beställ böcker**.

## Användarroller

Den publicerade webbplatsen har ett administratörskonto för att hantera webbplatsens inställningar och ett redaktörskonto för att hantera innehåll.
