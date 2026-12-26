#!/bin/bash

# Run wget to take back up of indsearc.ac website data 

wget -r -N -nH --cut-dirs=2 --ftp-user=u5ukijxx8qvu --ftp-password='Bavdhan2025@' ftp://indsearch.ac/public_html -P /home/upendra/Public/Indsearch/Website/indsearch.ac


