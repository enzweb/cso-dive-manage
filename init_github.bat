@echo off
REM Script d'initialisation Git pour CSO Dive Manage
REM A executer apres avoir installe Git depuis https://git-scm.com/download/win

echo ========================================
echo Initialisation Git pour CSO Dive Manage
echo ========================================
echo.

REM Verifier si Git est installe
git --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERREUR] Git n'est pas installe!
    echo Veuillez telecharger et installer Git depuis: https://git-scm.com/download/win
    pause
    exit /b 1
)

echo [OK] Git est installe
echo.

REM Initialiser le repository
echo [1/5] Initialisation du repository Git...
git init
if %errorlevel% neq 0 (
    echo [ERREUR] Erreur lors de l'initialisation
    pause
    exit /b 1
)
echo [OK] Repository initialise
echo.

REM Demander les infos utilisateur
echo [2/5] Configuration de votre identite Git...
set /p USERNAME="Entrez votre nom (ex: Jean Dupont): "
set /p USEREMAIL="Entrez votre email (ex: jean@example.com): "

git config user.name "%USERNAME%"
git config user.email "%USEREMAIL%"
echo [OK] Identite configuree
echo.

REM Ajouter les fichiers
echo [3/5] Ajout des fichiers...
git add .
if %errorlevel% neq 0 (
    echo [ERREUR] Erreur lors de l'ajout des fichiers
    pause
    exit /b 1
)
echo [OK] Fichiers ajoutes
echo.

REM Premier commit
echo [4/5] Creation du commit initial...
git commit -m "Initial commit - CSO Dive Manage (Snipe-IT francise)"
if %errorlevel% neq 0 (
    echo [ERREUR] Erreur lors du commit
    pause
    exit /b 1
)
echo [OK] Commit cree
echo.

REM Instructions pour GitHub
echo [5/5] Configuration du remote GitHub...
echo.
echo ========================================
echo ETAPES SUIVANTES SUR GITHUB:
echo ========================================
echo.
echo 1. Allez sur https://github.com et connectez-vous
echo 2. Cliquez sur "+" puis "New repository"
echo 3. Nommez le repository: cso-dive-manage
echo 4. Cochez "Public" ou "Private" selon vos besoins
echo 5. Cliquez sur "Create repository"
echo 6. Copiez l'URL du repository (ex: https://github.com/VOTRE_PSEUDO/cso-dive-manage.git)
echo.
echo ========================================
echo PUIS EXECUTEZ CES COMMANDES:
echo ========================================
echo.
set /p GITHUBURL="Entrez l'URL de votre repository GitHub: "

if "%GITHUBURL%"=="" (
    echo [INFO] Vous pourrez ajouter le remote plus tard avec:
    echo git remote add origin https://github.com/VOTRE_PSEUDO/cso-dive-manage.git
    echo git push -u origin main
) else (
    git remote add origin %GITHUBURL%
    git branch -M main
    echo.
    echo [INFO] Push vers GitHub...
    git push -u origin main
    if %errorlevel% neq 0 (
        echo.
        echo [ERREUR] Erreur lors du push
        echo Si vous avez une erreur d'authentification, vous devez:
        echo - Soit utiliser un token GitHub (Settings - Developer settings - Personal access tokens)
        echo - Soit utiliser SSH: git@github.com:VOTRE_PSEUDO/cso-dive-manage.git
    )
)

echo.
echo ========================================
echo TERMINE!
echo ========================================
echo.
echo Votre camarade pourra cloner le projet avec:
echo git clone %GITHUBURL%
echo.
echo Voir README_CSO.md pour les instructions de deploiement
echo.
pause
