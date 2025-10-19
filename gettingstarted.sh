#!/bin/sh
sudo apt update
sudo apt upgrade
bash -c "$(curl -fsSL https://gef.blah.cat/sh)"
git clone https://github.com/STCB-team/workshop.git
cd workshop

