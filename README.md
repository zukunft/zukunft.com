# zukunft.com 

## Calculating with words

> **New here?** Start with the plain-language intro: [The idea behind zukunft.com](docs/idea_and_intro.md) · [auf Deutsch](docs/idee_und_einstieg.md)
>
> **Questions?** See the [FAQ](docs/faq.md) · [auf Deutsch](docs/faq_de.md)

This program should
- be a [Giant Global Graph](https://en.wikipedia.org/wiki/Giant_Global_Graph) (GGG) browser
- have a wordpress like frontend for the GGG using mayly a similar view editor
- make the GGG usable for a real-time [delphi-method](https://en.wikipedia.org/wiki/Delphi_method)
- be an [exoskeleton](https://en.wikipedia.org/wiki/Exoskeleton_(human)) for the brain
- make slow thinking ([Kahneman](https://en.wikipedia.org/wiki/Daniel_Kahneman)) faster
- allow each user have her/his own [OLAP cube](https://en.wikipedia.org/wiki/OLAP_cube)
- make efficient community learning easy by connecting all user OLAP cubes point to point
- allow double-sided tree structures within the cubes by using phrases
- use common sense by using opencyc via [conceptnet](https://conceptnet.io/)
- enable data exchange to [wikidata](https://www.wikidata.org/) and other interlinking databases
- secure the relevant LLM tokens to enable live learning without losing the [golden rule](https://en.wikipedia.org/wiki/Golden_Rule) as a target
- help everyone to move smart and fix it

See the [concept](docs/concept.md) for more details.

## main objects

the logical order of the main objects is
- word - use single words for better assignments
- verb - a predicate to connect two words
- triple - combine two words or triples with a verb
- source - import only data source
- ref - im- and export to external systems
- value - a number for calculation
- group - list of words or triples
- formula - expression for calculation
- result - numeric result of a formula
- view - named display mask
- component - parts of a display mask

More in the detailed [object description](docs/code_objects.md) and [functions](docs/main_functions.md)

## Installation

To install this version 0.0.3 on a [debian](https://wiki.debian.org/) 13 system (needed for PHP 8.4) do as root
e.g. in /home/your_user/:

Download only `install.sh` from the branch of the environment (`develop` for dev, `release` for test, `master` for prod),
read it and start it:
```bash
wget https://raw.githubusercontent.com/zukunft/zukunft.com/develop/script/install.sh
sudo bash install.sh
```
It asks for the settings and downloads the program. An empty answer selects the default, which is in brackets:
- how to install: `[direct]`, `docker` or `ansible`
- database: `[postgres]` or, only with `ansible`, `MySQL`
- environment: `[dev]`, `test` or `prod`, which also sets the branch
- each other setting that the pod needs e.g. `THIS_URL`; an empty answer creates a password

If a pod is installed already, `install.sh` asks whether to `[upgrade]` or to `reinstall` it. The reinstall removes the pod
with its database and asks all questions again. The default answers are the values of the existing `.env` (samples below),
e.g. of `/var/www/.env`.

With the [ansible role](deploy/ansible/README.md) from this computer by ssh on another server:
```bash
sudo bash install.sh ansible --host=pod.example.org
```

At the end the install repeats the settings with the created passwords in clear text. Save them, because the `.env` has
only the hash of the server admin password and none of the other login passwords.
The last line is e.g. "zukunft.com installation finished successfully". On a dev pod the start page is at
[localhost/http/view.php](http://localhost/http/view.php). More in [install](docs/install.md), also for docker.

To remove the pod, but not its database and its `.env` (more in [uninstall](docs/install.md#uninstall)):
```bash
sudo /var/www/html/script/uninstall.sh
```

### Upgrade from 0.0.2

Only once, for the release 0.0.3: the last step of `install.sh` that changes the pod imports the users and their data
of zukunft.com 0.0.2 from `/var/lib/zukunft/import_v0.0.2/`, the users json before the data json of each user. Before
the start of `install.sh`, copy the files of `php bin/convert_v0.0.2.php --out=...` e.g. `zukunft_v0.0.2_users.json` and
`zukunft_v0.0.2_data_justus.json` there:
```bash
install -d -m 0750 -o root -g www-data /var/lib/zukunft/import_v0.0.2
install -m 0640 -o root -g www-data zukunft_v0.0.2_*.json /var/lib/zukunft/import_v0.0.2/
```
The folder is outside the docroot, because the users json holds personal data, so delete the files after the install.
The install in docker has no such step. Each later release upgrades the database by a script instead.

### Samples of the .env

A development pod on the own computer:
```env
OS=debian
ENV=dev
BRANCH=develop
DB=postgres
THIS_URL=http://localhost/
PGSQL_HOST=localhost
```

A test pod with the release branch:
```env
OS=debian
ENV=test
BRANCH=release
DB=postgres
POD_NAME=test.example.org
THIS_URL=https://test.example.org/
PGSQL_HOST=localhost
SERVER_ADMIN_IP=203.0.113.10
```

A production pod with the master branch:
```env
OS=debian
ENV=prod
BRANCH=master
DB=postgres
POD_NAME=example.org
THIS_URL=https://www.example.org/
PGSQL_HOST=localhost
SERVER_ADMIN_IP=203.0.113.10
SERVER_ADMIN_MAIL=admin@example.org
```

The passwords e.g. `PGSQL_PASSWORD`, `POD_SECRET` and `ADMIN_PW` come from `install.sh`. The login passwords are used only for
the setup, so the install removes them from the deployed `.env`; the database admin password stays for a later
setup of the database.
`SERVER_ADMIN_IP` is the fixed ip of the admin who may open the server admin page.

## Planned changes

For [versions 0.0.3](https://github.com/users/zukunft/projects/1) these changes are planned
- [JSON import](https://github.com/zukunft/zukunft.com/issues/11)
- [system masks](https://github.com/zukunft/zukunft.com/issues/72)
- start page

and for [versions 0.0.4](https://github.com/users/zukunft/projects/2)
- fix the unit and integration tests

and for versions 0.0.5
- improve the setup and update script


## Coding Guidelines

this code follows the principle of Antoine de Saint-Exupéry

"Il semble que la perfection soit atteinte non quand il n'y a plus rien à ajouter,
mais quand il n'y a plus rien à retrancher."

Or in English: "reduce to the max"

The code use for zukunft.com should be as simple as possible and have only a few dependencies and each part as capsuled as possible,
so basically follow the [Zen of Python](https://www.python.org/dev/peps/pep-0020/)
The minimal requirements are a [LAPP/LAMP server](https://wiki.debian.org/LaMp) and an HTML (using some HTML5 features) browser.
If you see anything that does not look simple to you, please request a change in [issues](https://github.com/zukunft/zukunft.com/issues) or write an email to timon@zukunft.com


Target user experience:
- **one-to-one**: business logic as you would explain it to a human
  each formula should have 3 to 5, max 8 elements due to the limitation of the human work memory
- **user sandbox**: the look and feel should never change without confirmation by the user
- **don't disturb**: suggested changes should never prevent the user from continuing
- **always sorted**: the messages to the user should be sorted by criticality but taking the reaction time into account
- prevent duplicates in the values or formulas to force user to social interaction

General coding principles:
1. **Don't repeat yourself**: [one point](https://en.wikipedia.org/wiki/Don%27t_repeat_yourself) of change (but coded repeating by intention can be used)
2. **test**: each facade function should have a unit test called from test_units.php or test_unit_db.php
  with zukunft.com/test a complete unit and integration test
  best: first write the test and then the code
3. **only needed dependencies**: use the least external code possible to reduce the [weak points](https://archive.fosdem.org/2021/schedule/event/dep_as_strong_as_the_weakest_link/)
4. **best guess**: assume almost everything can happen and in case of incomplete data use best guess assumptions to complete the process but report the assumption to the calling function and create the message to the user if all assumptions are collected
5. **never change** a running system (until you have a very, very good reason)
6. **one click update**: allow to update a pod with one click [on the fly](https://en.wikipedia.org/wiki/Continuous_delivery)
7. **log in/out**: all user changes and data im- and export are logged with an undo and redo option
8. **small code package**: split if function and classes are getting too big or at least the most important functions within a class should be on top of each class
9. **error detection** and tracking: in case something unexpected happens the code should try to create an internal error message to enable later debugging
10. **self speaking** error messages
11. **shared api** with in code auto check
12. capsule: each class and method should check the consistency of the input parameters at the beginning

Coding team suggestions
- daily max 15 min physical **standup** where all member confirm the daily target
- improve the **definition of done** of a story (ticket) until all team members understand it
- all team members **vote** simultaneously for 1, 2, 3, 5, 8 or max 13 story-points
- if a story has more points it is split
- when all agree on the story-points the story is assigned to one member
- critical: if there is a delay other team member **offer to help** (no blaming)  
- at the sprint retro one selects a perspective that the other done not know for spontaneous answers
- **one tool** (not two or more) per purpose: git, tickets, wiki, message e.g. element.io

LLM KI usage
- for LLM KI systems the [LLM coding guide](docs/llm/coding.md) might be helpfully

Decisions
- use this program for a mind map with all arguments where each has a weight and value and all changes are logged

Deployment process
1. do the changes and commits in the feature branch related to the issue e.g. "feature/134-create-a-docker-script-and-a-docu-how-to-use"
2. review the code and merge it to "develop"
3. test it and if it is fine, merge it to the staging branch "release"
4. if the public test is fine, merge it to master and update the production system using the CI/CD Process, which needs to be created

More in the detailed [coding guidelines](docs/code_guidelines.md)
