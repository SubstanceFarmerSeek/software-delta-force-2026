#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# 2y2p-6d86
