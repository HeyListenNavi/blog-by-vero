import pc from '@images/desk/pc.webp';
import notes from '@images/desk/notes.webp';
import sertralina from '@images/desk/sertralina.webp';
import clock from '@images/desk/clock.webp';
import keyboard from '@images/desk/keyboard.webp';
import orangepi from '@images/desk/orangepi.webp';
import eliza from '@images/desk/eliza.webp';
import mouse from '@images/desk/mouse.webp';
import bigClock from '@images/desk/big-clock.webp';
import books from '@images/desk/books.webp';
import glasses from '@images/desk/glasses.webp';

export default () => ({
    brightness: 0,
    objects: {
        'pc': {
            'name': 'PC',
            'type': 'desktop',
            'image': pc,
            'svg': 'M871.5 135L619 157.5L596 180L603 228.5L649.5 475L693.5 708C713.667 823.5 754.3 1056 755.5 1062C756.7 1068 770.667 1077.83 777.5 1082L975 1073.5L1548.5 1077.5C1761.33 1075.67 2187.9 1072.1 2191.5 1072.5C2195.1 1072.9 2212 1068.67 2220 1066.5L2298 672.5L2382.5 186L2366 158.5L2344 152L2136 133L1931.5 122.5L1647.5 112.5H1415L1069 125L871.5 135Z',
        },
        'notes': {
            'name': 'Notes',
            'type': 'notebook',
            'image': notes,
            'svg': 'M1786.5 1711.5L1406 1574L1261.5 1844.5L1674.5 2003.5L1786.5 1711.5Z',
        },
        'sertralina': {
            'name': 'Sertralina',
            'type': 'model',
            'image': sertralina,
            'svg': 'M609.5 1452L378.5 1611.5L456 1729L687.5 1560.5L609.5 1452Z',
        },
        'clock': {
            'name': 'Clock',
            'type': 'object',
            'folder': 'clock',
            'image': clock,
            'svg': 'M187.5 1414.5L180.5 1414L174 1418L170 1425.5L173.5 1434L180 1440L183.5 1450.5L191.5 1459L196 1469L205 1479.5L218.5 1490.5L227 1502L239 1512.5L253.5 1518.5L249.5 1528L253.5 1536.5L265 1540L271 1533.5V1518.5L278.5 1516.5L297 1512L325.5 1494.5L343.5 1474L353.5 1453H371L375 1447L371 1433L355 1431L353.5 1412.5L343.5 1394L315.5 1373.5L312.5 1354.5L298.5 1347.5L293.5 1334H274.5L269.5 1344.5L262 1340H237L195 1368L183.5 1392L187.5 1414.5Z',
        },
        'keyboard': {
            'name': 'Keyboard',
            'type': 'keyboard',
            'image': keyboard,
            'svg': 'M1788 1181.5L934.5 1163L889.5 1542.5L1788 1554V1181.5Z',
        },
        'orangepi': {
            'name': 'Orange Pi',
            'type': 'object',
            'folder': 'orangepi',
            'image': orangepi,
            'svg': 'M830 1581.5L775.5 1671L626.5 1688.5C625.333 1691.17 622.9 1697.1 622.5 1699.5C622.1 1701.9 630.333 1712.83 634.5 1718L752 1711.5L745.5 1730L791 1754.5L982 1831L1056.5 1681.5L830 1581.5',
        },
        'eliza': {
            'name': 'Eliza',
            'type': 'object',
            'folder': 'eliza',
            'image': eliza,
            'svg': 'M466.5 1116L440 1126.5L393.5 1165.5L383 1193.5L382.5 1209.5L387 1232L399 1251.5L411 1272L436.5 1292L447.5 1297.5L461.5 1295.5L471 1300L489 1297C490.167 1300.5 492.5 1307.7 492.5 1308.5C492.5 1309.3 495.167 1327.17 496.5 1336L503 1346L509 1346.5L516 1344.5L522.5 1345L529.5 1340.5L535.5 1341L544.5 1338.5L555.5 1337L563 1333.5L568 1326.5L570.5 1318.5L572 1306.5L576.5 1300.5L581.5 1296.5L588 1287V1270L591.5 1261L595 1243L586 1233.5V1226L576.5 1219.5L566.5 1223L572 1218V1200L578.5 1191.5L576.5 1171.5L562 1155L523 1128.5L494 1116H466.5Z',
        },
        'mouse': {
            'name': 'Mouse',
            'type': 'mouse',
            'image': mouse,
            'svg': 'M2066 1086L2039 1094.5C2024.83 1123.17 1996 1181.5 1994 1185.5C1992 1189.5 1978.5 1218.5 1972 1232.5L1940.5 1297.5V1332L1958 1384.5L1997 1412.5L2056.5 1417L2112.5 1390.5L2137 1325L2151.5 1275L2193.5 1171L2197 1147L2151 1094.5L2125.5 1086H2066Z',
        },
        'bigClock': {
            'name': 'Big Clock',
            'type': 'object',
            'folder': 'big-clock',
            'image': bigClock,
            'svg': 'M2344.5 994.5C2344.1 997.7 2342 1019.83 2341 1030.5L2327.5 1049.5L2316 1089L2322 1125.5L2325 1154.5L2360.5 1192.5L2403 1227.5L2458 1239L2474 1250.5H2497.5L2513.5 1234.5L2534 1227.5L2556 1206L2580.5 1178L2613 1162.5L2637 1132.5L2645 1086.5V1046L2625.5 997.5L2597.5 978L2586.5 961L2513.5 917.5L2472.5 909L2453.5 907L2412 909L2384 917.5L2364.5 941L2360.5 968C2355.33 975.5 2344.9 991.3 2344.5 994.5Z',
        },
        'books': {
            'name': 'Books',
            'type': 'model',
            'image': books,
            'svg': 'M2351.5 1393C2315.17 1409.67 2241.8 1443.4 2239 1445L2217 1477.5L2613.5 2087.5L2639 2095L2834 1985L3065.5 1846.5L3057 1813.5L3019 1753.5L3110 1699L3091 1666.5L3050.5 1604L3106 1543.5L2746.5 1162.5L2724 1165L2439 1321.5L2368 1367L2351.5 1393Z',
        },
        'glasses': {
            'name': 'Glasses',
            'type': 'object',
            'folder': 'glasses',
            'image': glasses,
            'svg': 'M2050.5 1605.5L2018.5 1621.5H2005.5C2004.17 1625.17 2001 1632.9 1999 1634.5C1997 1636.1 1999.83 1643.83 2001.5 1647.5L1992 1665.5V1681L1966 1686.5L1971.5 1716H1995.5L1999 1731.5L2018.5 1754L2045.5 1766.5L2089 1769L2123 1762.5L2141.5 1751.5L2161.5 1766.5L2144 1791.5L2149 1803L2156.5 1806.5V1824L2164.5 1849.5L2185 1877.5L2210 1893L2243 1898L2247.5 1916.5L2264 1911.5L2267 1895L2290 1883L2311 1872L2322.5 1858.5V1834.5L2326 1796L2298.5 1746.5L2254.5 1733L2222 1728.5L2198.5 1739.5L2191 1728.5L2177 1716L2152 1702.5L2155 1674.5L2144 1642.5L2123 1616.5L2085 1605.5H2050.5Z',
        },
    },
    activeObject: null,
    hoveredObject: null,
    isFullscreen: false,
    fullscreenSupported: typeof document !== 'undefined' && Boolean(document.fullscreenEnabled),

    init() {
        document.addEventListener('fullscreenchange', () => {
            this.isFullscreen = Boolean(document.fullscreenElement);
        });
    },

    async toggleFullscreen() {
        if (!this.fullscreenSupported) {
            return;
        }

        try {
            if (document.fullscreenElement) {
                await document.exitFullscreen();
            } else {
                await document.documentElement.requestFullscreen();
            }
        } catch (error) {
            console.error(error);
        }
    },
});
