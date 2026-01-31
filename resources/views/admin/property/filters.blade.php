tanwendung auszuführenden Tasks verwendet werden muss:

	Task: Kommunikation mit dem Analysis-Server mithilfe von TCP/IP oder HTTP 
	Dateigruppe: 1 

	Task: Lesen von lokalen MOLAP-Cubedateien (multidimensionale OLAP)
	Dateigruppe: 1 

	Task: Lesen von lokalen ROLAP-Cubedateien (relationale OLAP)
	Dateigruppe: 1 

	Task: Erstellen und Aktualisieren lokaler Cubes 
	Dateigruppe: 2 

	Task: Lesen von OLAP- und relationalen Dataminingmodellen
	Dateigruppe: 3 

Sie müssen MDAC vor der Installation von PivotTable Service installieren. Die Dateigruppen 2 und 3 können kombiniert werden, wenn die gesamte Suite von Komponenten benötigt wird. Falls Sie PivotTable Service mit Microsoft Windows 95 installieren, müssen Sie Distributed COM (DCOM) installieren, bevor Sie MDAC installieren. Weitere Informationen zum Verteilen und Installieren von MDAC finden Sie in der MSDN Library unter http://msdn.microsoft.com/.

Die PivotTable(r) Service-Dateien müssen mit Ausnahme der Ressourcendateien (Dateien mit der Erweiterung RLL) in dem folgenden Pfad installiert werden:

	"System Drive"\Programme\Gemeinsame Dateien\System\OLE DB

Nach der Installation der erforderlichen Komponenten müssen die folgenden Komponenten ebenfalls mithilfe von "Regsvr32.exe" oder ihren eigenen DLLSelfRegister-Funktionen registriert werden: 

	Msolap80.dll
	Msolui80.dll
	Msmdgd80.dll
	Msmdcb80.dll
	Msdmine.dll
	Msdmeng.dll 

Die Ressourcendateien "Msolap80.rll", "Olapuir.rll" und "Msdmine.rll" müssen in dem folgenden Pfad installiert werden:

	"System Drive"\Programme\Gemeinsame Dateien\System\OLE DB\Resources\1031

Beachten Sie beim Registrieren von DLLs die folgenden Abhängigkeiten: 

(a) "Mso