cd public_html
find -type f | xargs chmod 644 ; find -type d | xargs chmod 755 ; chmod 750 . -c
git init
git add README.md
git commit -m "first commit"
git config user.name AbdulMuqeet13
git config user.email malikabdul274.am@gmail.com
git branch -M main
git commit -m "first commit"
