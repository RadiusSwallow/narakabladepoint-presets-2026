"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Aimbot': 'Naraka Bladepoint entry called Aimbot.',
    'Combo Helper': 'Naraka Bladepoint entry called Combo Helper.',
    'ESP': 'Preset ESP on the Naraka Bladepoint page.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# page-mydu-51231a
