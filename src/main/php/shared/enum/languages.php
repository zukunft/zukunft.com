<?php

/*

    shared/enum/languages.php - a shared database based enum for fixed languages
    -------------------------


    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\enum;

enum languages: string
{

    // list of the languages that have a coded functionality
    const string DEFAULT = "en";
    const int DEFAULT_ID = 1;
    const string DEFAULT_NAME = "English";
    const string DEFAULT_COM = "the system language, so each word must be unique for all users in this language";
    const string TN_READ = "English";
    const string DEFAULT_LOCAL_NAME = "English";
    // the plural of most English names, used only if the user has set no plural for a name
    const string DEFAULT_PLURAL_SUFFIX = "s";
    // the code ids of the languages for which every translation must exist e.g. the translation file and the docs
    const array MAIN_LANGUAGES = [languages::DEFAULT, languages::TRANSLATE];
    // the languages besides English into which the json data of the pod is translated, the languages of the start pages
    const array DATA_LANGUAGES = [
        languages::TRANSLATE,
        languages::EMOTIONAL,
        languages::NICE,
        languages::OFTEN,
        languages::LONG_CHAR,
        languages::REVERSE
    ];

    // a regional variant of English without a translation file, so e.g. its footer link opens the start view
    const string US_ENGLISH = "en_us";
    const string US_ENGLISH_LOCAL_NAME = "US English";
    // the languages of the world menu of the navbar and of the footer of the start pages; another language of the
    // database e.g. Hindi or the regional variant Swiss German is shown only in the view of all languages
    // (views::LANGUAGE_SELECT)
    const array MENU_LANGUAGES = [
        languages::DEFAULT,
        languages::US_ENGLISH,
        ...languages::DATA_LANGUAGES
    ];

    // a regional variant of German, whose translation file has only its own texts e.g. "Pendente" for "Ausstehende"
    const string SWISS_GERMAN = "de_ch";
    const string SWISS_GERMAN_LOCAL_NAME = "Deutsch (Schweiz)";
    const int SWISS_GERMAN_ID = 149;
    const string SWISS_GERMAN_NAME = "Swiss Standard German";
    // the language of each regional variant whose texts it shows if it has none of its own
    const array VARIANT_BASE = [languages::SWISS_GERMAN => languages::TRANSLATE];
    // the letters that a regional variant writes differently in the texts of its base language e.g. "Strasse"
    // TODO Prio 2 create a list with automatic language translations for different languages that have only small differences in written
    const array VARIANT_LETTERS = [languages::SWISS_GERMAN => ['ß' => 'ss', 'ẞ' => 'SS']];

    const string TRANSLATE = "de";
    const string TRANSLATE_WIKI = "de";
    const int TRANSLATE_ID = 3;
    const string TRANSLATE_NAME = "German";
    const string TRANSLATE_COM = "a translation to standard German";
    const string TRANSLATE_LOCAL_NAME = "Deutsch";
    const int TRANSLATE_USAGE = 95000000;

    const string EMOTIONAL = "it";
    const int EMOTIONAL_ID = 4;

    const string NICE = "fr";
    const int NICE_ID = 5;
    const string NICE_NAME = "French";
    const string NICE_COM = "Le français est une langue indo-européenne de la famille des langues romanes dont les locuteurs sont appelés francophones";
    const string NICE_LOCAL_NAME = "Français";

    const string OFTEN = "es";
    const int OFTEN_ID = 6;
    const string OFTEN_NAME = "Spanish";
    const string OFTEN_COM = "El español o castellano es una lengua romance procedente del latín hablado, perteneciente a la familia de lenguas indoeuropeas";
    const string OFTEN_LOCAL_NAME = "Español";

    const string LONG_CHAR = "zh";
    const int LONG_CHAR_ID = 7;
    const string LONG_CHAR_NAME = "Chinese";
    const string LONG_CHAR_COM = "漢語又稱中文 是源自东亚的一类分析语，为汉民族的母语";
    const string LONG_CHAR_LOCAL_NAME = "漢語";

    const string REVERSE = "ar";
    const int REVERSE_ID = 8;
    const string REVERSE_NAME = "Arabic";
    const string REVERSE_COM = "ٱللُّغَةُ ٱلْعَرَبِيَّة هي أكثر اللغات السامية تحدثًا، وإحدى أكثر اللغات انتشاراً في العالم، يتحدثها أكثر من 467 مليون نسمة.";
    const string REVERSE_LOCAL_NAME = "العربية";

    // a language of the database that is not in MENU_LANGUAGES, because nothing is translated into it yet
    const string EXTRA = "hi";
    const int EXTRA_ID = 9;
    const string EXTRA_NAME = "Hindi";
    const string EXTRA_LOCAL_NAME = "हिन्दी";

}