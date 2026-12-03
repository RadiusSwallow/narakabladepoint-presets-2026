.PHONY: test run install

install:
	pip install -e .

test:
	PYTHONPATH=src python -m unittest discover -s tests -v

run:
	python -m narakabladepoint_presets_2026 --list
# page-mydu-51231a
