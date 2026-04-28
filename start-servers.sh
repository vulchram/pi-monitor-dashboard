#!/bin/sh

#path to postgresql data file
#postgres -D /home/dragon/Projects/senior-design/data >logfile 2>&1 &
psql -h /home/dragon/pgsocket -d seniordesign
#php -S localhost:8000 &


