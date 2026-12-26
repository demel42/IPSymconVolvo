<?php

declare(strict_types=1);

trait VolvoLocalLib
{
    public static $IS_UNAUTHORIZED = IS_EBASE + 10;
    public static $IS_FORBIDDEN = IS_EBASE + 11;
    public static $IS_SERVERERROR = IS_EBASE + 12;
    public static $IS_HTTPERROR = IS_EBASE + 13;
    public static $IS_NOLOGIN = IS_EBASE + 14;
    public static $IS_INVALIDDATA = IS_EBASE + 15;
    public static $IS_APIERROR = IS_EBASE + 16;
    public static $IS_AUTHERROR = IS_EBASE + 17;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_UNAUTHORIZED, 'icon' => 'error', 'caption' => 'Instance is inactive (unauthorized)'];
        $formStatus[] = ['code' => self::$IS_FORBIDDEN, 'icon' => 'error', 'caption' => 'Instance is inactive (forbidden)'];
        $formStatus[] = ['code' => self::$IS_SERVERERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (server error)'];
        $formStatus[] = ['code' => self::$IS_HTTPERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (http error)'];
        $formStatus[] = ['code' => self::$IS_NOLOGIN, 'icon' => 'error', 'caption' => 'Instance is inactive (not logged in)'];
        $formStatus[] = ['code' => self::$IS_INVALIDDATA, 'icon' => 'error', 'caption' => 'Instance is inactive (invalid data)'];
        $formStatus[] = ['code' => self::$IS_APIERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (api error)'];
        $formStatus[] = ['code' => self::$IS_AUTHERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (authentification flow error)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_UNAUTHORIZED:
            case self::$IS_FORBIDDEN:
            case self::$IS_SERVERERROR:
            case self::$IS_HTTPERROR:
            case self::$IS_INVALIDDATA:
                $class = self::$STATUS_RETRYABLE;
                break;
            case self::$IS_NOLOGIN:
                @$connection_type = $this->ReadPropertyInteger('connection_type');
                // bei Entwicklerschlüssel macht das Modul das Login selber
                $class = $connection_type == self::$CONNECTION_DEVELOPER ? self::$STATUS_RETRYABLE : self::$STATUS_INVALID;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    // Authentifizierungs-Methode
    public static $CONNECTION_UNDEFINED = 0;
    public static $CONNECTION_OAUTH = 1;
    public static $CONNECTION_DEVELOPER = 2;

    // Kommando auslösen
    private static $VOLVO_TRIGGER_COMMAND_EXECUTE = 0;
    private static $VOLVO_TRIGGER_COMMAND_PENDING = 1;

    // Antriebsart
    private static $VOLVO_DRIVE_TYPE_UNKNOWN = 0;
    private static $VOLVO_DRIVE_TYPE_ELECTRIC = 1;
    private static $VOLVO_DRIVE_TYPE_HYBRID = 2;
    private static $VOLVO_DRIVE_TYPE_COMBUSTION = 3;

    // Motor-Status
    private static $VOLVO_ENGINE_STATE_UNKNOWN = 0;
    private static $VOLVO_ENGINE_STATE_STOPPED = 1;
    private static $VOLVO_ENGINE_STATE_RUNNING = 2;

    // Ladekabel/Stecker
    private static $VOLVO_CONNECTION_STATE_UNSPECIFIED = 0;
    private static $VOLVO_CONNECTION_STATE_CONNECTED = 1;
    private static $VOLVO_CONNECTION_STATE_DISCONNECTED = 2;
    private static $VOLVO_CONNECTION_STATE_FAULT = 3;

    // Ladezustand
    private static $VOLVO_CHARGING_STATE_UNSPECIFIED = 0;
    private static $VOLVO_CHARGING_STATE_IDLE = 1;
    private static $VOLVO_CHARGING_STATE_SCHEDULED = 2;
    private static $VOLVO_CHARGING_STATE_CHARGING = 3;
    private static $VOLVO_CHARGING_STATE_DONE = 4;
    private static $VOLVO_CHARGING_STATE_ERROR = 5;

    // Zentralverriegelung
    private static $VOLVO_CENTRALLOCK_STATE_UNKNOWN = 0;
    private static $VOLVO_CENTRALLOCK_STATE_UNLOCKED = 1;
    private static $VOLVO_CENTRALLOCK_STATE_LOCKED = 2;

    // Tür
    private static $VOLVO_DOOR_STATE_UNKNOWN = 0;
    private static $VOLVO_DOOR_STATE_OPEN = 1;
    private static $VOLVO_DOOR_STATE_CLOSED = 2;
    private static $VOLVO_DOOR_STATE_AJAR = 3;

    // Fenster
    private static $VOLVO_WINDOW_STATE_UNKNOWN = 0;
    private static $VOLVO_WINDOW_STATE_OPEN = 1;
    private static $VOLVO_WINDOW_STATE_CLOSED = 2;
    private static $VOLVO_WINDOW_STATE_AJAR = 3;

    // Reifen
    private static $VOLVO_TYRE_STATE_UNSPECIFIED = 0;
    private static $VOLVO_TYRE_STATE_NO_WARNING = 1;
    private static $VOLVO_TYRE_STATE_VERY_LOW_PRESSURE = 2;
    private static $VOLVO_TYRE_STATE_LOW_PRESSURE = 3;
    private static $VOLVO_TYRE_STATE_HIGH_PRESSURE = 4;

    // Definition der Variablenprofile des Moduls (auch Grundlage der Darstellungen)
    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'Volvo.Failure':
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => false, 'Name' => $this->Translate('No'), 'Farbe' => -1],
                        ['Wert' => true, 'Name' => $this->Translate('Yes'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Volvo.TriggerCommand':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_TRIGGER_COMMAND_EXECUTE, 'Name' => $this->Translate('Execute'), 'Farbe' => 0x3ADF00],
                        ['Wert' => self::$VOLVO_TRIGGER_COMMAND_PENDING, 'Name' => $this->Translate('Pending'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Volvo.EngineState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_ENGINE_STATE_UNKNOWN, 'Name' => $this->Translate('unknown'), 'Farbe' => 0xEE0000],
                        ['Wert' => self::$VOLVO_ENGINE_STATE_STOPPED, 'Name' => $this->Translate('stopped'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_ENGINE_STATE_RUNNING, 'Name' => $this->Translate('running'), 'Farbe' => 0x228B22],
                    ],
                ];
                break;
            case 'Volvo.ConnectionState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_CONNECTION_STATE_UNSPECIFIED, 'Name' => $this->Translate('unspecified'), 'Farbe' => 0xEE0000],
                        ['Wert' => self::$VOLVO_CONNECTION_STATE_CONNECTED, 'Name' => $this->Translate('connected'), 'Farbe' => 0x228B22],
                        ['Wert' => self::$VOLVO_CONNECTION_STATE_DISCONNECTED, 'Name' => $this->Translate('disconnected'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_CONNECTION_STATE_FAULT, 'Name' => $this->Translate('fault'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Volvo.ChargingState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_CHARGING_STATE_UNSPECIFIED, 'Name' => $this->Translate('unspecified'), 'Farbe' => 0xEE0000],
                        ['Wert' => self::$VOLVO_CHARGING_STATE_IDLE, 'Name' => $this->Translate('idle'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_CHARGING_STATE_SCHEDULED, 'Name' => $this->Translate('scheduled'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_CHARGING_STATE_CHARGING, 'Name' => $this->Translate('charging'), 'Farbe' => 0x228B22],
                        ['Wert' => self::$VOLVO_CHARGING_STATE_DONE, 'Name' => $this->Translate('done'), 'Farbe' => 0x0000FF],
                        ['Wert' => self::$VOLVO_CHARGING_STATE_ERROR, 'Name' => $this->Translate('error'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Volvo.CentralLockState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_CENTRALLOCK_STATE_UNKNOWN, 'Name' => $this->Translate('unknown'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_CENTRALLOCK_STATE_UNLOCKED, 'Name' => $this->Translate('unlocked'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_CENTRALLOCK_STATE_LOCKED, 'Name' => $this->Translate('locked'), 'Farbe' => -1],
                    ],
                ];
                break;
            case 'Volvo.DoorState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_DOOR_STATE_UNKNOWN, 'Name' => $this->Translate('unknown'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_DOOR_STATE_OPEN, 'Name' => $this->Translate('open'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_DOOR_STATE_CLOSED, 'Name' => $this->Translate('closed'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_DOOR_STATE_AJAR, 'Name' => $this->Translate('ajar'), 'Farbe' => -1],
                    ],
                ];
                break;
            case 'Volvo.WindowState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_WINDOW_STATE_UNKNOWN, 'Name' => $this->Translate('unknown'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_WINDOW_STATE_OPEN, 'Name' => $this->Translate('open'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_WINDOW_STATE_CLOSED, 'Name' => $this->Translate('closed'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_WINDOW_STATE_AJAR, 'Name' => $this->Translate('vent position'), 'Farbe' => -1],
                    ],
                ];
                break;
            case 'Volvo.TyreState':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => self::$VOLVO_TYRE_STATE_UNSPECIFIED, 'Name' => $this->Translate('unknown'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_TYRE_STATE_NO_WARNING, 'Name' => $this->Translate('ok'), 'Farbe' => -1],
                        ['Wert' => self::$VOLVO_TYRE_STATE_VERY_LOW_PRESSURE, 'Name' => $this->Translate('very low pressure'), 'Farbe' => 0xEE0000],
                        ['Wert' => self::$VOLVO_TYRE_STATE_LOW_PRESSURE, 'Name' => $this->Translate('low pressure'), 'Farbe' => 0xEE0000],
                        ['Wert' => self::$VOLVO_TYRE_STATE_HIGH_PRESSURE, 'Name' => $this->Translate('high pressure'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Volvo.Mileage':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' km',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Distance',
                    'associations' => [],
                ];
                break;
            case 'Volvo.FuelAmount':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' l',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Range':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' km',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Location':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 5,
                    'icon'         => 'Car',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Altitude':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' m',
                    'min'          => 0,
                    'max'          => 360,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindDirection',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Heading':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' °',
                    'min'          => 0,
                    'max'          => 360,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'WindDirection',
                    'associations' => [],
                ];
                break;
            case 'Volvo.BatteryCapacity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kWh',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Volvo.BatteryChargeLevel':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Minutes':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' min',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Volvo.FuelConsumption':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' l/100km',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Volvo.EnergyConsumption':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' kWh/100km',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Speed':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' km/h',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Volvo.Distance':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' km',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Distance',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames(): array
    {
        return [
            'Volvo.Failure',
            'Volvo.TriggerCommand',
            'Volvo.EngineState',
            'Volvo.ConnectionState',
            'Volvo.ChargingState',
            'Volvo.CentralLockState',
            'Volvo.DoorState',
            'Volvo.WindowState',
            'Volvo.TyreState',
            'Volvo.Mileage',
            'Volvo.FuelAmount',
            'Volvo.Range',
            'Volvo.Location',
            'Volvo.Altitude',
            'Volvo.Heading',
            'Volvo.BatteryCapacity',
            'Volvo.BatteryChargeLevel',
            'Volvo.Minutes',
            'Volvo.FuelConsumption',
            'Volvo.EnergyConsumption',
            'Volvo.Speed',
            'Volvo.Distance',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }

    private function DriveTypeMapping(): array
    {
        return [
            self::$VOLVO_DRIVE_TYPE_ELECTRIC => [
                'caption' => 'electric',
            ],
            self::$VOLVO_DRIVE_TYPE_HYBRID => [
                'caption' => 'hybrid',
            ],
            self::$VOLVO_DRIVE_TYPE_COMBUSTION => [
                'caption' => 'combustion',
            ],
        ];
    }

    private function DriveTypeAsOptions()
    {
        $maps = $this->DriveTypeMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e['caption'],
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function DriveType2String($driveType)
    {
        $maps = $this->DriveTypeMapping();
        if (isset($maps[$driveType])) {
            $ret = $this->Translate($maps[$driveType]['caption']);
        } else {
            $ret = $this->Translate('Unknown drive type');
            if ($driveType != self::$VOLVO_DRIVE_TYPE_UNKNOWN) {
                $ret .= ' ' . $driveType;
            }
        }
        return $ret;
    }

    private function MapEngineState($s)
    {
        $str2enum = [
            'UNKNOWN' => self::$VOLVO_ENGINE_STATE_UNKNOWN,
            'STOPPED' => self::$VOLVO_ENGINE_STATE_STOPPED,
            'RUNNING' => self::$VOLVO_ENGINE_STATE_RUNNING,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_ENGINE_STATE_UNKNOWN;
        }
        return $e;
    }

    private function MapConnectionState($s)
    {
        $str2enum = [
            'CONNECTED'    => self::$VOLVO_CONNECTION_STATE_CONNECTED,
            'DISCONNECTED' => self::$VOLVO_CONNECTION_STATE_DISCONNECTED,
            'FAULT'        => self::$VOLVO_CONNECTION_STATE_FAULT,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_CONNECTION_STATE_UNSPECIFIED;
        }
        return $e;
    }

    private function MapChargingState($s)
    {
        $str2enum = [
            'IDLE'      => self::$VOLVO_CHARGING_STATE_IDLE,
            'SCHEDULED' => self::$VOLVO_CHARGING_STATE_SCHEDULED,
            'CHARGING'  => self::$VOLVO_CHARGING_STATE_CHARGING,
            'DONE'      => self::$VOLVO_CHARGING_STATE_DONE,
            'ERROR'     => self::$VOLVO_CHARGING_STATE_ERROR,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_CHARGING_STATE_UNSPECIFIED;
        }
        return $e;
    }

    private function MapCentralLockState($s)
    {
        $str2enum = [
            'UNKNOWN'  => self::$VOLVO_CENTRALLOCK_STATE_UNKNOWN,
            'UNLOCKED' => self::$VOLVO_CENTRALLOCK_STATE_UNLOCKED,
            'LOCKED'   => self::$VOLVO_CENTRALLOCK_STATE_LOCKED,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_CENTRALLOCK_STATE_UNKNOWN;
        }
        return $e;
    }

    private function MapDoorState($s)
    {
        $str2enum = [
            'UNKNOWN' => self::$VOLVO_DOOR_STATE_UNKNOWN,
            'OPEN'    => self::$VOLVO_DOOR_STATE_OPEN,
            'CLOSED'  => self::$VOLVO_DOOR_STATE_CLOSED,
            'AJAR'    => self::$VOLVO_DOOR_STATE_AJAR,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_DOOR_STATE_UNKNOWN;
        }
        return $e;
    }

    private function MapWindowState($s)
    {
        $str2enum = [
            'UNKNOWN' => self::$VOLVO_WINDOW_STATE_UNKNOWN,
            'OPEN'    => self::$VOLVO_WINDOW_STATE_OPEN,
            'CLOSED'  => self::$VOLVO_WINDOW_STATE_CLOSED,
            'AJAR'    => self::$VOLVO_WINDOW_STATE_AJAR,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_WINDOW_STATE_UNKNOWN;
        }
        return $e;
    }

    private function MapTyreState($s)
    {
        $str2enum = [
            'UNSPECIFIED'       => self::$VOLVO_TYRE_STATE_UNSPECIFIED,
            'NO_WARNING'        => self::$VOLVO_TYRE_STATE_NO_WARNING,
            'VERY_LOW_PRESSURE' => self::$VOLVO_TYRE_STATE_VERY_LOW_PRESSURE,
            'LOW_PRESSURE'      => self::$VOLVO_TYRE_STATE_LOW_PRESSURE,
            'HIGH_PRESSURE'     => self::$VOLVO_TYRE_STATE_HIGH_PRESSURE,
        ];

        if (isset($str2enum[$s])) {
            $e = $str2enum[$s];
        } else {
            $this->SendDebug(__FUNCTION__, 'unknown value "' . $s . '"', 0);
            $e = self::$VOLVO_TYRE_STATE_UNSPECIFIED;
        }
        return $e;
    }
}
