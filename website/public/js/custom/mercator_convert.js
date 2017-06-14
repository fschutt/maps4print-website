/// JS implementation of accurate Mercator projection, 
/// to be used at larger scales
/// Copyright 2006 Christopher Schmidt 
/// see: http://wiki.openstreetmap.org/wiki/Mercator
/// 

var sm_a = 6378137.0;
var sm_b = 6356752.314;

/// Converts degrees to radians.
function DegToRad(deg) { return (deg / 180.0 * pi) }

/// Converts radians to degrees.
function RadToDeg(rad) { return (rad / pi * 180.0) }

/// Converts a longitude to meter using the mercator projection
function ToMercatorX(lon) {
    return sm_a * DegToRad(lon);
}

/// Converts a longitude to meter using the mercator projection
function FromMercatorX(x) {
    return RadToDeg(x / sm_a);
}

/// Converts a latitude to meter using the mercator projection
function ToMercatorY(lat) {

    if (lat > 89.5) {
        lat = 89.5;
    }

    if (lat < -89.5) {
        lat = -89.5;
    }

    var temp = sm_b / sm_a;
    var es = 1.0 - (temp * temp);
    var eccent = Math.sqrt(es);
    var phi = DegToRad(lat);
    var sinphi = Math.sin(phi);
    var con = eccent * sinphi;
    var com = .5 * eccent;
    con = Math.pow((1.0-con)/(1.0+con), com);
    var ts = Math.tan(.5 * (Math.PI*0.5 - phi))/con;
    var y = 0 - sm_a * Math.log(ts);

    return y;
}

/// Converts a longitude to meter using the mercator projection
function FromMercatorY(y) {
                        
    var temp = sm_b / sm_a;
    var e = Math.sqrt(1.0 - (temp * temp));
    var lat = RadToDeg(PjPhi2(Math.exp( 0 - (y / sm_a)), e));

    return lat;
}

/// Taken from http://wiki.openstreetmap.org/wiki/Mercator - used in reverse mercator function
function PjPhi2(ts, e) {

    var N_ITER=15;
    var HALFPI=Math.PI/2;
    
    var TOL=0.0000000001;
    var eccnth, phi, con, dphi;
    var i;
    var eccnth = .5 * e;
    phi = HALFPI - 2. * Math.atan (ts);
    i = N_ITER;

    do {
        con = e * Math.sin (phi);
        dphi = HALFPI - 2. * Math.atan (ts * Math.pow((1. - con) / (1. + con), eccnth)) - phi;
        phi += dphi;
        
    } while ( Math.abs(dphi)>TOL && --i);

    return phi;
}

/// Wrapper: calculates meter in mercator from a lon and lat pair
function LatLonToMercatorXY(lat, lon) {
    return [ToMercatorX(lon),ToMercatorY(lat)];
}

/// Wrapper: calculates lat and lon using the mercator projection from an x and y pair
function MercatorXYToLatLon(x, y) {
    return [FromMercatorX(x), FromMercatorY(y)];
}

/// Old stuff, maybe needed later
/*
    /// Get the horizontal circumference of the earth at a specifi latitude
    /// lat in degrees
    /// not needed, utmconvert takes care of correct converting
    function get_circumference_at_lat(lat) {

        // missing distance of the latitude to the nearest pole, in degrees
        var lat_to_pole = null;

        if (lat < 0.0) {
            lat_to_pole = -90.0 - lat;
        } else {
            lat_to_pole = 90.0 - lat;
        }

        lat = deg_to_rad(lat);
        
        var f1 = Math.pow((Math.pow(WGS_ELLIPSOID.a, 2) * Math.cos(lat)), 2);
        var f2 = Math.pow((Math.pow(WGS_ELLIPSOID.b, 2) * Math.sin(lat)), 2);
        var f3 = Math.pow((WGS_ELLIPSOID.a * Math.cos(lat)), 2);
        var f4 = Math.pow((WGS_ELLIPSOID.b * Math.sin(lat)), 2);

        // radius of center of earth to surface, on ellipsoid
        var radius_earth_center =  Math.sqrt((f1 + f2) / (f3 + f4));
        var radius_lat_horizontal = Math.sin(deg_to_rad(lat_to_pole)) * radius_earth_center;
        var circumference_horizontal = 2.0 * Math.PI * radius_lat_horizontal;

        return circumference_horizontal;
    }

    /// Converts degrees to radians
    function deg_to_rad(deg)
    {
        return (deg * Math.PI  / 180.0);
    }


    /// Converts radians to degrees
    function rad_to_deg(rad)
    {
      return (rad * 180.0 / Math.PI);
    }
*/